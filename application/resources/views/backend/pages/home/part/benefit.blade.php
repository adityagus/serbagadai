@php
    $benefitIcons = [
        'document' => 'Dokumen / Pengajuan Mudah',
        'clock' => 'Jam / Proses Cepat',
        'lock' => 'Gembok / Aman & Bersegel',
        'shield' => 'Perisai / Asuransi & OJK',
        'wallet' => 'Dompet / Pencairan Dana',
        'check' => 'Centang / Transparan',
    ];

    $benefitColors = [
        'orange' => 'Oranye',
        'teal' => 'Teal / Hijau Kebiruan',
        'blue' => 'Biru',
    ];
@endphp

<div class="col-md-12 benefit">
    <form action="javascript:;" id="form-benefit-header">
        {{ csrf_field() }}
        <br />
        <div class="row">
            <div class="col-md-5">
                <div class="form-group" id="benefit_title">
                    <label class="control-label">Judul Section Keuntungan</label>
                    <input type="text" name="benefit_title" class="form-control"
                        value="{{ @$content->benefit_title ?: 'Keuntungan Gadai di Serba Gadai' }}"
                        placeholder="Contoh: Keuntungan Gadai di Serba Gadai">
                    <div id="benefit_title_error" class="help-block help-block-error"></div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="form-group" id="benefit_sub_title">
                    <label class="control-label">Subjudul Section Keuntungan</label>
                    <textarea name="benefit_sub_title" class="form-control" rows="2"
                        placeholder="Masukkan deskripsi singkat section keuntungan">{{ @$content->benefit_sub_title ?: 'Serba Gadai senantiasa memberikan kemudahan layanan gadai barang elektronik yang aman dan transparan dengan izin  Otoritas Jasa Keuangan (OJK).' }}</textarea>
                    <div id="benefit_sub_title_error" class="help-block help-block-error"></div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 text-right">
                <button type="button" class="btn btn-primary" onclick="saveBenefitHeader()">
                    <i class="fa fa-save"></i> Simpan Header
                </button>
            </div>
        </div>
    </form>

    <hr />

    <div class="row benefit_items">
        <div class="col-md-12">
            <h5><b>Daftar Keuntungan Gadai</b></h5>
            <div class="row">
                <div class="form-group">
                    <div class="col-sm-3" id="b_title0">
                        <input type="text" class="form-control" name="title0" maxlength="80" placeholder="Judul Keuntungan">
                        <div id="b_title0_error" class="help-block help-block-error"></div>
                    </div>
                    <div class="col-sm-3" id="b_description0">
                        <textarea class="form-control" name="description0" rows="2" placeholder="Deskripsi singkat keuntungan"></textarea>
                        <div id="b_description0_error" class="help-block help-block-error"></div>
                    </div>
                    <div class="col-sm-2" id="b_icon0">
                        <select class="form-control" name="icon0">
                            @foreach ($benefitIcons as $iconKey => $iconLabel)
                                <option value="{{ $iconKey }}">{{ $iconLabel }}</option>
                            @endforeach
                        </select>
                        <div id="b_icon0_error" class="help-block help-block-error"></div>
                    </div>
                    <div class="col-sm-2" id="b_color0">
                        <select class="form-control" name="color0">
                            @foreach ($benefitColors as $colorKey => $colorLabel)
                                <option value="{{ $colorKey }}">{{ $colorLabel }}</option>
                            @endforeach
                        </select>
                        <div id="b_color0_error" class="help-block help-block-error"></div>
                    </div>
                    <div class="col-sm-1" id="b_priority0">
                        <input type="number" class="form-control" name="priority0" min="1" value="{{ count($content->benefits) + 1 }}" placeholder="Urutan">
                        <div id="b_priority0_error" class="help-block help-block-error"></div>
                    </div>
                    <div class="col-sm-1">
                        <button class="btn btn-sm btn-success" type="button" onclick="saveBenefitItem(0)">
                            <i class="fa fa-plus"></i> Tambah
                        </button>
                    </div>
                </div>
            </div>

            <table class="table table-striped table-bordered table-hover" style="margin-top: 20px">
                <thead>
                    <tr>
                        <th style="text-align: center; width: 50px;">No</th>
                        <th style="text-align: center">Judul</th>
                        <th style="text-align: center">Deskripsi</th>
                        <th style="text-align: center; width: 170px;">Ikon</th>
                        <th style="text-align: center; width: 140px;">Warna</th>
                        <th style="text-align: center; width: 90px;">Urutan</th>
                        <th style="text-align: center; width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($content->benefits as $key => $benefit)
                        <tr id="benefit_tr_{{ $key + 1 }}">
                            <td style="text-align: center">{{ $key + 1 }}</td>
                            <td id="b_title{{ $key + 1 }}">
                                <input type="text" name="title{{ $key + 1 }}" maxlength="80" class="form-control"
                                    value="{{ @$benefit->title }}" placeholder="Judul Keuntungan">
                                <div id="b_title{{ $key + 1 }}_error" class="help-block help-block-error"></div>
                            </td>
                            <td id="b_description{{ $key + 1 }}">
                                <textarea class="form-control" name="description{{ $key + 1 }}" rows="3"
                                    placeholder="Deskripsi keuntungan">{{ @$benefit->description }}</textarea>
                                <div id="b_description{{ $key + 1 }}_error" class="help-block help-block-error"></div>
                            </td>
                            <td id="b_icon{{ $key + 1 }}">
                                <select class="form-control" name="icon{{ $key + 1 }}">
                                    @foreach ($benefitIcons as $iconKey => $iconLabel)
                                        <option value="{{ $iconKey }}" {{ @$benefit->icon === $iconKey ? 'selected' : '' }}>
                                            {{ $iconLabel }}
                                        </option>
                                    @endforeach
                                </select>
                                <div id="b_icon{{ $key + 1 }}_error" class="help-block help-block-error"></div>
                            </td>
                            <td id="b_color{{ $key + 1 }}">
                                <select class="form-control" name="color{{ $key + 1 }}">
                                    @foreach ($benefitColors as $colorKey => $colorLabel)
                                        <option value="{{ $colorKey }}" {{ @$benefit->color === $colorKey ? 'selected' : '' }}>
                                            {{ $colorLabel }}
                                        </option>
                                    @endforeach
                                </select>
                                <div id="b_color{{ $key + 1 }}_error" class="help-block help-block-error"></div>
                            </td>
                            <td id="b_priority{{ $key + 1 }}">
                                <input type="number" name="priority{{ $key + 1 }}" min="1" class="form-control"
                                    value="{{ @$benefit->priority }}">
                                <div id="b_priority{{ $key + 1 }}_error" class="help-block help-block-error"></div>
                            </td>
                            <td style="text-align: center">
                                <button type="button" class="btn btn-sm btn-primary" onclick="saveBenefitItem({{ $key + 1 }})">
                                    <i class="fa fa-save"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-danger" onclick="deleteBenefitItem({{ $key + 1 }})">
                                    <i class="fa fa-remove"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                Belum ada data keuntungan di CMS. Tambahkan item di atas untuk menggantikan konten default.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('customJs')
    <script type="text/javascript">
        function saveBenefitHeader() {
            swal({
                title: "Yakin Simpan Data?",
                text: "Header keuntungan akan disimpan",
                icon: "warning",
                buttons: {
                    cancel: true,
                    confirm: {
                        text: 'Simpan!',
                        closeModal: false,
                    },
                },
            }).then((process) => {
                if (!process) return;

                $('.benefit .form-group').removeClass('has-error');
                $('.benefit .help-block-error').html('');

                $.ajax({
                    url: "{{ route('admin.pages.home.benefit.save') }}",
                    type: "POST",
                    data: new FormData($("#form-benefit-header")[0]),
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status) {
                            swal({
                                title: 'Berhasil Simpan Data',
                                text: response.message,
                                icon: 'success',
                                timer: 1500
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            swal({
                                title: 'Gagal Simpan Data',
                                text: response.message,
                                icon: 'error',
                                timer: 2000
                            });
                            if (response.error) {
                                ['benefit_title', 'benefit_sub_title'].forEach(function(field) {
                                    if (field in response.error) {
                                        $('.benefit #' + field).addClass('has-error');
                                        $('.benefit #' + field + '_error').html(response.error[field]);
                                    }
                                });
                            }
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        swal({
                            title: 'System Error',
                            text: errorThrown,
                            icon: 'error',
                            timer: 1500
                        });
                    }
                });
            });
        }

        function saveBenefitItem(id) {
            $('.benefit_items .has-error').removeClass('has-error');
            $('.benefit_items .help-block-error').html('');

            swal({
                title: "Yakin Simpan Data Keuntungan?",
                text: "Data item keuntungan akan disimpan",
                icon: "warning",
                buttons: {
                    cancel: true,
                    confirm: {
                        text: 'Simpan!',
                        closeModal: false,
                    },
                },
            }).then((process) => {
                if (!process) return;

                var formData = new FormData();
                formData.append('id', id);
                formData.append('_token', '{{ csrf_token() }}');
                formData.append('title' + id, $('.benefit_items [name=title' + id + ']').val());
                formData.append('description' + id, $('.benefit_items [name=description' + id + ']').val());
                formData.append('icon' + id, $('.benefit_items [name=icon' + id + ']').val());
                formData.append('color' + id, $('.benefit_items [name=color' + id + ']').val());
                formData.append('priority' + id, $('.benefit_items [name=priority' + id + ']').val());

                $.ajax({
                    url: "{{ route('admin.pages.home.benefit.item.save') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(data) {
                        if (data.status) {
                            swal({
                                title: 'Berhasil Simpan Data!',
                                text: data.message,
                                icon: 'success',
                                timer: 1500
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            swal({
                                title: 'Gagal Simpan Data',
                                text: data.message,
                                icon: 'error',
                                timer: 2000
                            });
                            if (data.error) {
                                ['title', 'description', 'icon', 'color', 'priority'].forEach(function(prefix) {
                                    var key = prefix + id;
                                    if (key in data.error) {
                                        $('.benefit_items #b_' + key).addClass('has-error');
                                        $('.benefit_items #b_' + key + '_error').html(data.error[key]);
                                    }
                                });
                            }
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        swal({
                            title: 'System Error',
                            text: errorThrown,
                            icon: 'error',
                            timer: 1500
                        });
                    }
                });
            });
        }

        function deleteBenefitItem(id) {
            swal({
                title: "Yakin Hapus Data?",
                text: "Data keuntungan akan dihapus permanen",
                icon: "warning",
                buttons: {
                    cancel: true,
                    confirm: {
                        text: 'Hapus!',
                        closeModal: false,
                    },
                },
            }).then((process) => {
                if (!process) return;

                $.ajax({
                    url: "{{ route('admin.pages.home.benefit.item.delete') }}",
                    type: "POST",
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: id
                    },
                    success: function(data) {
                        if (data.status) {
                            swal({
                                title: 'Berhasil Hapus Data!',
                                text: data.message,
                                icon: 'success',
                                timer: 1500
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            swal({
                                title: 'Gagal Hapus Data',
                                text: data.message,
                                icon: 'error',
                                timer: 2000
                            });
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        swal({
                            title: 'System Error',
                            text: errorThrown,
                            icon: 'error',
                            timer: 1500
                        });
                    }
                });
            });
        }
    </script>
@endpush
