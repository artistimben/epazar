@extends('pages.template')

@section('title', 'Kariyer - Ticaret Marketplace')

@php
$pageTitle = 'Kariyer';
$pageSubtitle = 'Geleceği şekillendiren ekibimize katılın';
$breadcrumbs = [
    ['title' => 'Kurumsal', 'url' => '#']
];
$pageContent = '
<div class="row">
    <div class="col-12">
        <h2>Neden Ticaret Marketplace?</h2>
        <p>Ticaret Marketplace\'de çalışmak sadece bir iş değil, geleceği şekillendiren bir deneyimdir. İnovasyon, öğrenme ve büyüme odaklı bir kültürde kariyerinizi geliştirin.</p>
        
        <h2>Kültürümüz</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="text-center p-3">
                    <i class="bi bi-lightbulb text-primary" style="font-size: 2rem;"></i>
                    <h4>İnovasyon</h4>
                    <p>Yeni fikirleri destekliyor ve teknolojik yenilikleri takip ediyoruz</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="text-center p-3">
                    <i class="bi bi-people text-success" style="font-size: 2rem;"></i>
                    <h4>Takım Çalışması</h4>
                    <p>Güçlü ekip ruhu ve iş birliği kültürümüz var</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="text-center p-3">
                    <i class="bi bi-graph-up text-warning" style="font-size: 2rem;"></i>
                    <h4>Büyüme</h4>
                    <p>Sürekli öğrenme ve kişisel gelişim fırsatları sunuyoruz</p>
                </div>
            </div>
        </div>
        
        <h2>Açık Pozisyonlar</h2>
        <div class="accordion" id="jobsAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#job1">
                        Senior Backend Developer
                    </button>
                </h2>
                <div id="job1" class="accordion-collapse collapse show" data-bs-parent="#jobsAccordion">
                    <div class="accordion-body">
                        <p><strong>Deneyim:</strong> 5+ yıl</p>
                        <p><strong>Teknolojiler:</strong> PHP, Laravel, MySQL, Redis</p>
                        <p><strong>Açıklama:</strong> E-ticaret platformumuzun backend geliştirmelerini yapacak deneyimli developer arıyoruz.</p>
                        <a href="mailto:hr@ticaret.com?subject=Senior Backend Developer Başvurusu" class="btn btn-primary">Başvur</a>
                    </div>
                </div>
            </div>
            
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#job2">
                        Frontend Developer
                    </button>
                </h2>
                <div id="job2" class="accordion-collapse collapse" data-bs-parent="#jobsAccordion">
                    <div class="accordion-body">
                        <p><strong>Deneyim:</strong> 3+ yıl</p>
                        <p><strong>Teknolojiler:</strong> JavaScript, Vue.js, CSS, HTML</p>
                        <p><strong>Açıklama:</strong> Kullanıcı deneyimini geliştirecek frontend developer arıyoruz.</p>
                        <a href="mailto:hr@ticaret.com?subject=Frontend Developer Başvurusu" class="btn btn-primary">Başvur</a>
                    </div>
                </div>
            </div>
            
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#job3">
                        UX/UI Designer
                    </button>
                </h2>
                <div id="job3" class="accordion-collapse collapse" data-bs-parent="#jobsAccordion">
                    <div class="accordion-body">
                        <p><strong>Deneyim:</strong> 2+ yıl</p>
                        <p><strong>Araçlar:</strong> Figma, Adobe Creative Suite, Sketch</p>
                        <p><strong>Açıklama:</strong> Platform tasarımını geliştirecek yaratıcı designer arıyoruz.</p>
                        <a href="mailto:hr@ticaret.com?subject=UX/UI Designer Başvurusu" class="btn btn-primary">Başvur</a>
                    </div>
                </div>
            </div>
        </div>
        
        <h2>Yan Haklar</h2>
        <ul>
            <li>Rekabetçi maaş ve performans primi</li>
            <li>Sağlık sigortası ve diş sigortası</li>
            <li>Esnek çalışma saatleri ve uzaktan çalışma imkanı</li>
            <li>Eğitim ve konferans desteği</li>
            <li>Yıllık izin ve resmi tatiller</li>
            <li>Yemek kartı ve ulaşım desteği</li>
            <li>Spor salonu üyeliği</li>
            <li>Düzenli ekip etkinlikleri</li>
        </ul>
        
        <h2>Başvuru Süreci</h2>
        <div class="row">
            <div class="col-md-3 text-center mb-3">
                <div class="stats-card">
                    <h4>1</h4>
                    <p>Başvuru</p>
                </div>
            </div>
            <div class="col-md-3 text-center mb-3">
                <div class="stats-card">
                    <h4>2</h4>
                    <p>Değerlendirme</p>
                </div>
            </div>
            <div class="col-md-3 text-center mb-3">
                <div class="stats-card">
                    <h4>3</h4>
                    <p>Mülakat</p>
                </div>
            </div>
            <div class="col-md-3 text-center mb-3">
                <div class="stats-card">
                    <h4>4</h4>
                    <p>Sonuç</p>
                </div>
            </div>
        </div>
    </div>
</div>
';
$showContactInfo = true;
@endphp
