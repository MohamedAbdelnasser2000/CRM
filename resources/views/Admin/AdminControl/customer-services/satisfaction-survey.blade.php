@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('cs.dashboard') }}">الرئيسية</a></li>
    <li class="breadcrumb-item active">استبيان رضا العملاء</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0">
                        <i class="fas fa-star-half-alt me-1"></i> استبيان رضا العملاء
                    </h4>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <img src="/dist/img/1.jpg" alt="أحمد سمير" class="avatar-img rounded-circle mb-2" width="80">
                        <h5>أحمد سمير</h5>
                        <p class="text-muted">بايثون — المستوى المتقدم</p>
                        <div class="alert alert-light">
                            <i class="fas fa-info-circle me-1"></i>
                            نقدر وقتك — الاستبيان يستغرق 60 ثانية فقط.
                        </div>
                    </div>
                    
                    <form id="surveyForm">
                        <div class="mb-4">
                            <label class="form-label d-block">1. درجة رضاك عن خدمة العملاء؟</label>
                            <div class="d-flex justify-content-center">
                                <div class="rating">
                                    <input type="radio" id="star5" name="rating" value="5" checked>
                                    <label for="star5" title="5 نجوم"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="star4" name="rating" value="4">
                                    <label for="star4" title="4 نجوم"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="star3" name="rating" value="3">
                                    <label for="star3" title="3 نجوم"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="star2" name="rating" value="2">
                                    <label for="star2" title="2 نجوم"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="star1" name="rating" value="1">
                                    <label for="star1" title="1 نجمة"><i class="fas fa-star"></i></label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">2. ما الذي أعجبك في الخدمة؟</label>
                            <textarea class="form-control" rows="2" placeholder="مثال: سرعة الرد، الاحترافية...">سرعة الرد والاحترافية</textarea>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">3. ما الذي يمكن تحسينه؟</label>
                            <textarea class="form-control" rows="2" placeholder="مثال: وقت الانتظار، وضوح المعلومات...">وقت الانتظار أحيانًا طويل</textarea>
                        </div>
                        
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="contactMe">
                            <label class="form-check-label" for="contactMe">
                                أرغب في تلقي مكالمة توضيحية من المدير
                            </label>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-1"></i> إرسال الاستبيان
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="card mt-4">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-gift me-1"></i> شكرًا لك!
                </div>
                <div class="card-body text-center">
                    <p class="mb-0"> لقد أكملت استبيان رضا العملاء بنجاح.  ENSKIPA.</p>
                    <p class="mb-0">
                        <br>
                        <strong>الكود: THANKYOU10</strong>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.rating { 
    unicode-bidi: bidi-override; 
    direction: rtl; 
}
.rating input { 
    display: none; 
}
.rating label { 
    font-size: 2rem; 
    color: #ddd; 
    cursor: pointer;
}
.rating input:checked ~ label,
.rating label:hover,
.rating label:hover ~ label { 
    color: #ffc107; 
}
</style>

@push('scripts')
<script>
document.getElementById('surveyForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    alert('✅ تم إرسال استبيان الرضا بنجاح\nشكرًا لثقتكم بـ ENSKIPA');
});
</script>
@endpush
@endsection