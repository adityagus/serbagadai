@extends('backend.layouts.template')

@section('pageTitle', 'UTM Tracking')

@push('customCss')
    <link href="{{ url('backend/assets/global/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('content')
    <div class="page-content-wrapper">
        <div class="page-content">
            <div class="page-bar">
                <ul class="page-breadcrumb">
                    <li><a href="{{ route('admin.dashboard') }}">Dashboard</a> <i class="fa fa-circle"></i></li>
                    <li><span>UTM Tracking</span></li>
                </ul>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="portlet light bordered margin-top-20">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-link font-dark"></i>
                                <span class="caption-subject font-dark bold uppercase">List UTM &amp; Unique Code</span>
                            </div>
                            <div class="actions">
                                <button type="button" class="btn btn-warning" data-toggle="modal"
                                    data-target="#modalWhatsappTemplate">
                                    <i class="fa fa-whatsapp"></i> Custom Text WhatsApp
                                </button>
                                <button type="button" class="btn btn-success" onclick="exportUtm()">
                                    <i class="fa fa-file-excel-o"></i> Export Excel
                                </button>
                                <button type="button" class="btn btn-primary" data-toggle="modal"
                                    data-target="#modalGenerateUtm">
                                    <i class="fa fa-link"></i> UTM Link Builder
                                </button>
                            </div>
                        </div>
                        <div class="portlet-body">
                            <table id="utmTable" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <td class="all">
                                            <input placeholder="Find Kode Unik" type="text" class="form-control"
                                                name="s_code" onchange="filterUtm()">
                                        </td>
                                        <td class="all">
                                            <input placeholder="Find Nama" type="text" class="form-control"
                                                name="s_customer_name" onchange="filterUtm()">
                                        </td>
                                        <td class="all">
                                            <input placeholder="Find Source" type="text" class="form-control"
                                                name="s_source" onchange="filterUtm()">
                                        </td>
                                        <td class="all">
                                            <input placeholder="Find Medium" type="text" class="form-control"
                                                name="s_medium" onchange="filterUtm()">
                                        </td>
                                        <td class="all">
                                            <input placeholder="Find Campaign" type="text" class="form-control"
                                                name="s_campaign" onchange="filterUtm()">
                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td class="all">
                                            <input placeholder="Find GPB" type="text" class="form-control"
                                                name="s_gpb" onchange="filterUtm()">
                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <th>Kode Unik</th>
                                        <th>Nama</th>
                                        <th>Setuju Promo</th>
                                        <th>UTM Source</th>
                                        <th>UTM Medium</th>
                                        <th>UTM Campaign</th>
                                        <th>UTM Term</th>
                                        <th>UTM Content</th>
                                        <th>UTM GPB</th>
                                        <th>Landing URL</th>
                                        <th>Created</th>
                                        <th style="width: 110px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Generate Unique Code UTM -->
    <div class="modal fade" id="modalGenerateUtm" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form id="formGenerateUtm">
                    @csrf
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title bold">UTM Link Builder</h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>UTM Source <span class="text-danger">*</span></label>
                            <input type="text" name="utm_source" class="form-control"
                                placeholder="Contoh: instagram, google, tiktok" required maxlength="150">
                        </div>
                        <div class="form-group">
                            <label>UTM Medium</label>
                            <input type="text" name="utm_medium" class="form-control"
                                placeholder="Contoh: cpc, social, banner" maxlength="150">
                        </div>
                        <div class="form-group">
                            <label>UTM Campaign</label>
                            <input type="text" name="utm_campaign" class="form-control"
                                placeholder="Contoh: promo_emas_desember" maxlength="150">
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>UTM Term</label>
                                    <input type="text" name="utm_term" class="form-control" placeholder="Opsional"
                                        maxlength="150">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>UTM Content</label>
                                    <input type="text" name="utm_content" class="form-control" placeholder="Opsional"
                                        maxlength="150">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>UTM GPB</label>
                            <input type="text" name="utm_gpb" class="form-control"
                                placeholder="Contoh: Cikarang" maxlength="150">
                        </div>
                        <div class="form-group">
                            <label>Target URL (Opsional)</label>
                            <input type="text" name="landing_url" class="form-control" value="{{ url('/simulasi') }}"
                                placeholder="{{ url('/simulasi') }}" maxlength="500" disabled>
                        </div>
                        <div class="form-group" id="utmPreviewWrapper"
                            style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px; padding: 12px; margin-bottom: 0;">
                            <label class="bold" style="margin-bottom: 6px; display: block;">Preview Link UTM</label>
                            <div class="input-group">
                                <input type="text" id="utmPreviewUrl" class="form-control" readonly
                                    placeholder="Isi UTM Source untuk melihat preview link...">
                                <span class="input-group-btn">
                                    <button type="button" class="btn btn-info" id="btnCopyPreviewUtm"
                                        onclick="copyPreviewUtmUrl()" disabled>
                                        <i class="fa fa-copy"></i> Copy
                                    </button>
                                </span>
                            </div>
                            <small class="text-muted" style="display: block; margin-top: 6px;">
                                Hanya preview link (tidak masuk ke tabel). Data baru masuk ke tabel UTM saat pengunjung klik
                                Ajukan Gadai di halaman simulasi.
                            </small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Custom Text WhatsApp -->
    <div class="modal fade" id="modalWhatsappTemplate" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form id="formWhatsappTemplate">
                    @csrf
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title bold"><i class="fa fa-whatsapp text-success"></i> Custom Text WhatsApp Simulasi</h4>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-info" style="font-size: 12px; margin-bottom: 15px;">
                            <strong>Placeholder yang tersedia:</strong><br>
                            <code>{nama}</code>, <code>{barang}</code>, <code>{wilayah}</code> (Elektronik),
                            <code>{kadar}</code> &amp; <code>{berat}</code> (Emas), <code>{estimasi}</code>,
                            <code>{sumber}</code>, <code>{utm_source}</code>, <code>{utm_medium}</code>, <code>{utm_campaign}</code>,
                            <code>{utm_term}</code>, <code>{utm_content}</code>, <code>{utm_gpb}</code>,
                            <code>{kode_ref}</code> (dari unique_code DB), <code>{persetujuan}</code>.
                            <br><span class="text-muted">Baris yang placeholder-nya kosong (misal <code>{wilayah}</code> atau <code>{sumber}</code>) akan otomatis disembunyikan.</span>
                        </div>
                        <div class="form-group">
                            <label class="bold">Template WhatsApp - Simulasi Elektronik</label>
                            <textarea name="whatsapp_simulasi_elektronik" id="waTemplateElektronik" class="form-control" rows="6" maxlength="2000">{{ $waElektronik }}</textarea>
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="bold">Template WhatsApp - Simulasi Emas</label>
                            <textarea name="whatsapp_simulasi_emas" id="waTemplateEmas" class="form-control" rows="6" maxlength="2000">{{ $waEmas }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default pull-left" onclick="resetWaTemplateDefault()">Reset Default</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" id="btnSaveWaTemplate">Simpan Template</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('customJs')
    <script src="{{ url('backend/assets/global/datatable.js') }}" type="text/javascript"></script>
    <script src="{{ url('backend/assets/global/datatables/datatables.min.js') }}" type="text/javascript"></script>
    <script src="{{ url('backend/assets/global/datatables/plugins/bootstrap/datatables.bootstrap.js') }}"
        type="text/javascript"></script>
    <script src="{{ url('backend/assets/global/table-datatables-responsive.min.js') }}" type="text/javascript"></script>

    <script type="text/javascript">
        var utmTable = $('#utmTable').DataTable({
            'processing': true,
            'serverSide': true,
            'ajax': {
                url: "{{ route('admin.utm.data') }}",
                data: function(d) {
                    d['utm_logs_unique_code'] = $('[name=s_code]').val();
                    d['utm_logs_customer_name'] = $('[name=s_customer_name]').val();
                    d['utm_logs_utm_source'] = $('[name=s_source]').val();
                    d['utm_logs_utm_medium'] = $('[name=s_medium]').val();
                    d['utm_logs_utm_campaign'] = $('[name=s_campaign]').val();
                    d['utm_logs_utm_gpb'] = $('[name=s_gpb]').val();
                }
            },
            'dataType': 'json',
            'searching': false,
            'paging': true,
            'lengthChange': true,
            'columns': [{
                    data: 'unique_code',
                    name: 'unique_code'
                },
                {
                    data: 'customer_name',
                    name: 'customer_name',
                    defaultContent: '-'
                },
                {
                    data: 'offer_consent',
                    name: 'offer_consent',
                    searchable: false
                },
                {
                    data: 'utm_source',
                    name: 'utm_source',
                    defaultContent: '-'
                },
                {
                    data: 'utm_medium',
                    name: 'utm_medium',
                    defaultContent: '-'
                },
                {
                    data: 'utm_campaign',
                    name: 'utm_campaign',
                    defaultContent: '-'
                },
                {
                    data: 'utm_term',
                    name: 'utm_term',
                    defaultContent: '-'
                },
                {
                    data: 'utm_content',
                    name: 'utm_content',
                    defaultContent: '-'
                },
                {
                    data: 'utm_gpb',
                    name: 'utm_gpb',
                    defaultContent: '-'
                },
                {
                    data: 'landing_url',
                    name: 'landing_url'
                },
                {
                    data: 'created_at',
                    name: 'created_at',
                    searchable: false
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                }
            ],
            'info': true,
            'order': [
                [10, 'desc']
            ],
            'autoWidth': false
        });

        function filterUtm() {
            utmTable.draw();
        }

        function exportUtm() {
            var params = new URLSearchParams();
            var filters = {
                utm_logs_unique_code: $('[name=s_code]').val(),
                utm_logs_customer_name: $('[name=s_customer_name]').val(),
                utm_logs_utm_source: $('[name=s_source]').val(),
                utm_logs_utm_medium: $('[name=s_medium]').val(),
                utm_logs_utm_campaign: $('[name=s_campaign]').val(),
                utm_logs_utm_gpb: $('[name=s_gpb]').val()
            };
            Object.keys(filters).forEach(function(k) {
                if (filters[k]) params.set(k, filters[k]);
            });
            var qs = params.toString();
            window.open("{{ route('admin.utm.export') }}" + (qs ? '?' + qs : ''), '_blank');
        }

        function buildPreviewUtmUrl() {
            var source = $.trim($('[name=utm_source]').val());
            var previewInput = $('#utmPreviewUrl');
            var copyBtn = $('#btnCopyPreviewUtm');

            if (!source) {
                previewInput.val('');
                copyBtn.prop('disabled', true);
                return '';
            }

            var params = new URLSearchParams();
            params.set('utm_source', source);
            ['utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'utm_gpb'].forEach(function(key) {
                var val = $.trim($('[name=' + key + ']').val());
                if (val) params.set(key, val);
            });

            var baseUrl = $.trim($('[name=landing_url]').val()) || "{{ url('/simulasi') }}";
            var sep = baseUrl.indexOf('?') !== -1 ? '&' : '?';
            var fullUrl = baseUrl + sep + params.toString();

            previewInput.val(fullUrl);
            copyBtn.prop('disabled', false);
            return fullUrl;
        }

        $('#formGenerateUtm input').on('input', function() {
            buildPreviewUtmUrl();
        });

        $('#formGenerateUtm').on('submit', function(e) {
            e.preventDefault();
            var fullUrl = buildPreviewUtmUrl();
            if (!fullUrl) {
                alert('Pastikan UTM Source terisi.');
                $('[name=utm_source]').focus();
            }
        });

        function copyPreviewUtmUrl() {
            var url = $('#utmPreviewUrl').val();
            if (!url) return;
            var btn = $('#btnCopyPreviewUtm');
            btn.data('url', url);
            copyUtmUrl(btn[0]);
        }

        $('#modalGenerateUtm').on('hidden.bs.modal', function() {
            $('#formGenerateUtm')[0].reset();
            $('[name=landing_url]').val("{{ url('/simulasi') }}");
            $('#utmPreviewUrl').val('');
            $('#btnCopyPreviewUtm').prop('disabled', true);
        });

        function copyUtmUrl(btn) {
            var url = $(btn).data('url');
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(url);
            } else {
                var temp = $('<input>');
                $('body').append(temp);
                temp.val(url).select();
                document.execCommand('copy');
                temp.remove();
            }
            var oldHtml = $(btn).html();
            $(btn).html('<i class="fa fa-check"></i> Copied');
            setTimeout(function() {
                $(btn).html(oldHtml);
            }, 1500);
        }

        function deleteUtm(id) {
            if (!confirm('Hapus data UTM ini?')) return;
            $.ajax({
                url: "{{ url('admin/utm-delete') }}/" + id,
                type: 'POST',
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function() {
                    utmTable.draw();
                },
                error: function() {
                    alert('Gagal menghapus data UTM.');
                }
            });
        }

        var defaultWaElektronik = @json($defaultWaElektronik);
        var defaultWaEmas = @json($defaultWaEmas);

        function resetWaTemplateDefault() {
            $('#waTemplateElektronik').val(defaultWaElektronik);
            $('#waTemplateEmas').val(defaultWaEmas);
        }

        $('#formWhatsappTemplate').on('submit', function(e) {
            e.preventDefault();
            var btn = $('#btnSaveWaTemplate');
            btn.prop('disabled', true).text('Menyimpan...');

            $.ajax({
                url: "{{ route('admin.utm.whatsapp.save') }}",
                type: 'POST',
                data: $(this).serialize(),
                success: function(res) {
                    btn.prop('disabled', false).text('Simpan Template');
                    if (res && res.status === 'success') {
                        $('#modalWhatsappTemplate').modal('hide');
                        alert(res.message || 'Template berhasil disimpan.');
                    }
                },
                error: function() {
                    btn.prop('disabled', false).text('Simpan Template');
                    alert('Gagal menyimpan template WhatsApp.');
                }
            });
        });
    </script>
@endpush
