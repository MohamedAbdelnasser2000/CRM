<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use App\Models\CourseInstance;

class StudentGradesExport implements FromCollection, WithHeadings, WithTitle, WithStyles, WithMapping, WithEvents
{
    protected $courseInstance;
    protected $lectures;
    protected $students;
    protected $lectureStageMap;

    public function __construct($courseInstanceId)
    {
        $this->courseInstance = CourseInstance::with([
            'lectures' => function($q) {
                $q->orderBy('start_time', 'asc')
                  ->whereNotNull('assignment_max_grade')
                  ->where('assignment_max_grade', '>', 0);
            },
            'lectures.programStage', // ✅ تأكد من وجود هذه العلاقة في نموذج Lecture
            'enrollments.student.lead'
        ])->findOrFail($courseInstanceId);

        // فلترة المحاضرات التي تحتوي على واجبات
        $this->lectures = $this->courseInstance->lectures->filter(function($lecture) {
            return !empty($lecture->assignment_description_ar) || !empty($lecture->assignment_description_en);
        });

        // بناء خريطة: lecture_id => اسم الـ Program Stage
        $this->lectureStageMap = $this->lectures->mapWithKeys(function($lecture) {
            if ($lecture->programStage) {
                $name = app()->getLocale() == 'ar' 
                    ? ($lecture->programStage->name_ar ?? $lecture->programStage->title_en)
                    : ($lecture->programStage->name_en ?? $lecture->programStage->title_ar);
                return [$lecture->id => $name ?? 'عام'];
            }
            return [$lecture->id => 'عام'];
        });

        // فلترة الطلاب النشطين أو المكتملين فقط
        $this->students = $this->courseInstance->enrollments->filter(function($enrollment) {
            return $enrollment->student && in_array($enrollment->enrollment_status, ['active', 'completed']);
        });
    }

    public function collection()
    {
        $data = [];
        $num = 1;

        foreach ($this->students as $enrollment) {
            $student = $enrollment->student;
            $studentName = $student->full_name ?? ($student->lead ? $student->lead->full_name : 'غير محدد');
            
            $totalEarned = 0;
            $totalMax = 0;
            $lectureGrades = [];

            foreach ($this->lectures as $lecture) {
                $tracking = $lecture->studentTracking->firstWhere('student_id', $student->id);
                $maxGrade = $lecture->assignment_max_grade ?? 0;
                $earnedGrade = $tracking ? ($tracking->assignment_grade ?? 0) : 0;
                
                $totalEarned += $earnedGrade;
                $totalMax += $maxGrade;
                $lectureGrades[] = "{$earnedGrade}/{$maxGrade}";
            }

            $percentage = $totalMax > 0 ? round(($totalEarned / $totalMax) * 100, 2) : 0;

            $data[] = [
                $num++,
                $studentName,
                "{$percentage}%",
                ...$lectureGrades
            ];
        }

        return collect($data);
    }

    public function headings(): array
    {
        // ✅ الصف الأول: Trainee Information + أسماء الـ Program Stages
        $headerRow1 = ['Trainee Information']; // سيتم دمجه لاحقاً عبر A1:C1
        
        // إضافة أسماء الـ Stages للمحاضرات (سيتم دمج المتشابهة لاحقاً)
        foreach ($this->lectures as $lecture) {
            $headerRow1[] = $this->lectureStageMap[$lecture->id] ?? 'عام';
        }

        // ✅ الصف الثاني: فارغ، فارغ، إجمالي الدرجات، ثم الدرجة الكلية لكل task
        $headerRow2 = [
            '',  // فارغ تحت Num
            '',  // فارغ تحت Name
            $this->lectures->sum('assignment_max_grade'), // إجمالي الـ max grades
        ];
        foreach ($this->lectures as $lecture) {
            $headerRow2[] = $lecture->assignment_max_grade ?? 0;
        }

        // ✅ الصف الثالث: العناوين الفعلية
        $headerRow3 = ['Num', 'Name', 'Percentage'];
        foreach ($this->lectures as $lecture) {
            $title = app()->getLocale() == 'ar' 
                ? ($lecture->title_ar ?? $lecture->title_en)
                : ($lecture->title_en ?? $lecture->title_ar);
            $headerRow3[] = $title ?? 'محاضرة';
        }

        // إرجاع الثلاثة صفوف كـ headings
        return [$headerRow1, $headerRow2, $headerRow3];
    }

    public function map($row): array
    {
        return $row;
    }

    public function title(): string
    {
        $courseTitle = $this->courseInstance->course->title_ar ?? $this->courseInstance->course->title_en ?? 'Course';
        return mb_substr($courseTitle, 0, 31);
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // تنسيق الصف الأول (Trainee Information + Stages)
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '2E5C8A']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ],
            // تنسيق الصف الثاني (الدرجات الكلية)
            2 => [
                'font' => ['bold' => true, 'size' => 9],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'E7E9EB']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
            // تنسيق الصف الثالث (العناوين)
            3 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '4472C4']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
            // محاذاة الأعمدة
            'A' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]],
            'B' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT]],
            'C' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                
                // ✅ دمج "Trainee Information" عبر الأعمدة A1:C1
                $sheet->mergeCells('A1:C1');
                
                // ✅ دمج خلايا أسماء الـ Program Stages في الصف الأول
                $this->mergeStageCells($sheet);
                
                // ✅ ضبط عرض الأعمدة تلقائياً
                foreach (range('A', $sheet->getHighestColumn()) as $col) {
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }
                
                // ✅ تثبيت الصفوف الثلاثة الأولى عند التمرير
                $sheet->freezePane('A4');
            },
        ];
    }

    /**
     * دمج خلايا أسماء الـ Program Stages في الصف الأول
     */
    private function mergeStageCells(Worksheet $sheet)
    {
        $lecturesArray = $this->lectures->values()->all();
        $startIndex = 4; // العمود D هو بداية أعمدة المحاضرات
        
        $i = 0;
        while ($i < count($lecturesArray)) {
            $currentStage = $this->lectureStageMap[$lecturesArray[$i]->id] ?? 'عام';
            $startCol = $startIndex + $i;
            
            // البحث عن نهاية المجموعة لنفس الـ Stage
            $j = $i + 1;
            while ($j < count($lecturesArray) && 
                   ($this->lectureStageMap[$lecturesArray[$j]->id] ?? 'عام') === $currentStage) {
                $j++;
            }
            $endCol = $startIndex + $j - 1;
            
            // إذا كانت المجموعة أكثر من عمود واحد، قم بالدمج
            if ($endCol > $startCol) {
                $startLetter = Coordinate::stringFromColumnIndex($startCol);
                $endLetter = Coordinate::stringFromColumnIndex($endCol);
                $sheet->mergeCells("{$startLetter}1:{$endLetter}1");
            }
            
            $i = $j;
        }
    }
}