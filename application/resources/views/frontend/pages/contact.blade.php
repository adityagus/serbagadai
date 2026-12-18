@extends('frontend.layouts.template')

@section('pageTitle', 'Hubungi Kami')

@section('content')
<!-- Subpage Hero Section -->
<section class="subhero-section">
    <div class="container">
        <span class="section-badge">HUBUNGI KAMI</span>
        <h1 class="subhero-title">Hubungi & <span class="gold-text">Layanan Nasabah</span></h1>
        <p class="subhero-subtitle">Ada pertanyaan seputar simulasi gadai, sewa modal, atau lokasi cabang? Hubungi tim support {{ @$CONF->title ?? 'Gadai Mulia' }} secara cepat dan ramah.</p>
    </div>
</section>

<!-- Contact details and Form -->
<section class="page-content-section">
    <div class="container">
        <div class="about-detail-grid">
            <div>
                <h2 class="section-title-dark">Informasi Kontak Kantor Pusat</h2>
                <p class="section-desc">{{ @$CONF->title ?? 'Gadai Mulia' }} melayani pertanyaan Anda setiap hari kerja melalui saluran resmi berikut:</p>
                
                <div class="contact-info-list">
                    <div class="contact-info-item">
                        <span class="c-bullet" style="color: var(--primary);" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 7V3H2v18h20V7H12zM6 19H4v-2h2v2zm0-4H4v-2h2v2zm0-4H4V9h2v2zm0-4H4V5h2v2zm4 12H8v-2h2v2zm0-4H8v-2h2v2zm0-4H8V9h2v2zm0-4H8V5h2v2zm10 12h-8v-2h2v-2h-2v-2h2v-2h-2V9h8v10zm-2-8h-2v2h2v-2zm0 4h-2v2h2v-2z" />
                            </svg>
                        </span>
                        <div>
                            <strong>Alamat Kantor Pusat:</strong>
                            <p class="c-desc">{{ !empty($CONF->address) ? $CONF->address : 'Kirana Three Office Tower, Lt. 15. Kelapa Gading, Jakarta Utara, DKI Jakarta 14240' }}</p>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <span class="c-bullet" style="color: var(--primary);" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z" />
                            </svg>
                        </span>
                        <div>
                            <strong>WhatsApp / Telepon Hotline:</strong>
                            <p class="c-desc">{{ !empty($CONF->phone) ? $CONF->phone : '0811-8112-6771' }}</p>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <span class="c-bullet" style="color: var(--primary);" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z" />
                            </svg>
                        </span>
                        <div>
                            <strong>E-mail Support:</strong>
                            <p class="c-desc">{{ !empty($CONF->email) ? $CONF->email : 'cs@gadaimulia.com' }}</p>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <span class="c-bullet" style="color: var(--primary);" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z" />
                            </svg>
                        </span>
                        <div>
                            <strong>Jam Operasional:</strong>
                            <p class="c-desc">Senin - Minggu: 09:00 - 21:00 WIB</p>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 32px; border-radius: var(--radius-md); overflow: hidden; border: 1px solid var(--border-color);">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.444018333579!2d106.7731035745363!3d-6.5916036644350555!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c5f3675c9fb1%3A0xeefbdc100af8f62f!2sGadai%20Mulia%20-%20Bogor%3A%20Gadai%20Emas%20%26%20Elektronik%20(Hp%2C%20Laptop%2C%20Kamera)%20(Pergadaian)!5e0!3m2!1sen!2sid!4v1786525472878!5m2!1sen!2sid" width="100%" height="260" style="border:0; display: block;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                </div>
            </div>

            <div class="contact-form-wrapper contact">
                <form action="javascript:;" method="post" id="form-contact" class="contact-form">
                    {{ csrf_field() }}
                    <h3>Kirim Pesan Langsung</h3>
                    <p>Silakan isi form di bawah untuk mengirim pesan resmi kepada tim manajemen kami.</p>
                    
                    <div class="input-group" id="name" style="margin-bottom: 16px;">
                        <label class="input-label">Nama Lengkap</label>
                        <input type="text" name="name" class="input-select" placeholder="Masukkan nama lengkap Anda">
                        <div id="name_error" class="help-block help-block-error"></div>
                    </div>

                    <div class="input-group" id="email" style="margin-bottom: 16px;">
                        <label class="input-label">Email</label>
                        <input type="email" name="email" class="input-select" placeholder="Masukkan alamat email Anda">
                        <div id="email_error" class="help-block help-block-error"></div>
                    </div>
                    
                    <div class="input-group" id="phone" style="margin-bottom: 16px;">
                        <label class="input-label">Nomor WhatsApp / HP</label>
                        <input type="tel" name="phone" class="input-select" placeholder="Contoh: 08123456789">
                        <div id="phone_error" class="help-block help-block-error"></div>
                    </div>
                    
                    <div class="input-group" id="content" style="margin-bottom: 24px;">
                        <label class="input-label">Pesan Anda</label>
                        <textarea name="content" class="input-select textarea-input" rows="4" placeholder="Tuliskan pertanyaan atau pesan Anda di sini..."></textarea>
                        <div id="content_error" class="help-block help-block-error"></div>
                    </div>

                    <button type="button" onclick="send()" class="btn btn-primary btn-block">Kirim Pesan</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

@push('customJs')
<script type="text/javascript">
    function send() {
        swal({
            title: "Yakin Kirim Pesan?",
            text: "Pesan Anda akan dikirimkan ke tim kami",
            icon: "warning",
            buttons: {
                cancel: true,
                confirm: {
                    text: 'Kirim!',
                    closeModal: false,
                },
            },
        }).then((process) => {
            if (process) {
                $('.help-block-error').html('');

                $.ajax({
                    url: "{{ route('contact.send') }}",
                    type: "POST",
                    data: new FormData($("#form-contact")[0]),
                    processData: false,
                    contentType: false,
                    async: false,
                    success: function(response) {
                        if (response.status) {
                            swal({
                                title: 'Berhasil Simpan Data',
                                text: response.message,
                                icon: 'success',
                                timer: '1500'
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            swal({
                                title: 'Gagal Simpan Data',
                                text: response.message,
                                icon: 'error',
                                timer: '1500'
                            });

                            var error_arr = [];
                            @foreach(\App\Models\Contact::CONTACT_VALIDATION as $key => $value)
                            error_arr.push('{{ $key }}');
                            @endforeach

                            for (var i = 0; i < error_arr.length; i++) {
                                if (response.error && error_arr[i] in response.error) {
                                    $('.contact #' + error_arr[i] + '_error').html(response.error[error_arr[i]]);
                                }
                            }
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        swal({
                            title: 'System Error',
                            text: errorThrown,
                            icon: 'error',
                            timer: '1500'
                        });
                    }
                });
            }
        });
    }
</script>
@endpush
