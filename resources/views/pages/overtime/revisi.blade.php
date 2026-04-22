@extends('adminlte::page')

@section('title', 'HR | PT. Dwida Jaya Tama')

@section('content_header')
    <div class="container">
        <div class="row">
            <div class="col float-left">
                <h5><i class="fa fa-list"></i> <strong>Revisi Makan</strong></h5>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><strong>Detail SPL</strong></h3>
            <form id="dataForm" method="POST" action="{{ route('overtimes.post.revisi_makan', ['id' => $overtime->id]) }}">
                @csrf
                <div class="input-group form-group"> 
                    <input name="nomor" type="text" class="form-control" value="{{ $overtime->nomor }}" hidden="hidden">
                    <input name="bisnis" type="text" class="form-control" value="{{ $overtime->bisnis }}" hidden="hidden">
                    <input name="divisi" type="text" class="form-control" value="{{ $overtime->divisi }}" hidden="hidden">
                </div>

                <div class="input-group form-group">
                    <div class="input-group-append">
                        <div class="input-group-text">
                        <span class="fas fa-calendar" style="width: 15px"></span>
                        </div>
                    </div>
                    <select class="form-control" id="waktu" name="waktu" readonly>
                        <option value='Hari Kerja' {{ $overtime->waktu == 'Hari Kerja' ? 'selected="selected"' : '' }}>Hari Kerja</option>
                        <option value='Hari Libur' {{ $overtime->waktu == 'Hari Libur' ? 'selected="selected"' : '' }}>Hari Libur</option>
                    </select>    
                    <select class="form-control" id="shift" name="shift" readonly>
                        <option value="Shift 1" {{ $overtime->shift == 'Shift 1' ? 'selected="selected"' : '' }}>Shift 1</option>
                        <option value="Long Shift 2" {{ $overtime->shift == 'Long Shift 2' ? 'selected="selected"' : '' }}>Long Shift 2</option>
                        <option value="Non Shift" {{ $overtime->shift == 'Non Shift' ? 'selected="selected"' : '' }}>Non Shift</option>
                    </select>
                    <div class="input-group-prepend">
                        <span class="input-group-text" id="basic-addon1"><i class="fa fa-calendar-day"></i></span>
                    </div>
                    <input type="date" class="form-control" aria-label="date" id="date" name="date" value="{{$overtime->tanggalspl}}"
                        aria-describedby="basic-addon1" readonly>
                </div>

                <div class="input-group form-group">
                    <div class="input-group-append">
                        <div class="input-group-text">
                        <span class="fas fa-edit" style="width: 15px"></span>
                        </div>
                    </div>
                    <textarea name="catatan" placeholder="Catatan" type="text" class="form-control" readonly>{{ $overtime->catatan }}</textarea>
                </div>
                
                @if(Auth::user()->admin ==2 || Auth::user()->admin ==3 ||Auth::user()->admin ==4 ||Auth::user()->admin ==10)
                <div class="input-group form-group">
                    <div class="input-group-append">
                        <div class="input-group-text">
                        <span class="fas fa-check" style="width: 15px"></span>
                        </div>
                    </div>
                    @if(Auth::user()->admin != 4)
                        <input type="text" class="form-control" value="Telah di approve manajer" readonly="readonly">
                        <select class="form-control" name="manajer" hidden>
                            <option value='' {{ $overtime->manajer == '' ? 'selected="selected"' : '' }}>Acc. Manajer</option>
                            <option value='ditolak' {{ $overtime->manajer == 'ditolak' ? 'selected="selected"' : '' }}>Ditolak</option>
                            <option value='diterima' {{ $overtime->manajer == 'diterima' ? 'selected="selected"' : '' }}>Diterima</option>
                        </select>
                    @else
                    <select class="form-control" name="manajer">
                        <option value='' {{ $overtime->manajer == '' ? 'selected="selected"' : '' }}>Acc. Manajer</option>
                        <option value='ditolak' {{ $overtime->manajer == 'ditolak' ? 'selected="selected"' : '' }}>Ditolak</option>
                        <option value='diterima' {{ $overtime->manajer == 'diterima' ? 'selected="selected"' : '' }}>Diterima</option>
                    </select>
                    @endif
                    @if(Auth::user()->admin ==2 || Auth::user()->admin ==3)
                    <div class="input-group-append">
                        <div class="input-group-text">
                        <span class="fas fa-check" style="width: 15px"></span>
                        </div>
                    </div>                                 
                    <select class="form-control" name="hr" id="hr" disabled>
                        <option value='' {{ $overtime->hr == '' ? 'selected="selected"' : '' }}>Acc. HR</option>
                        <option value='ditolak' {{ $overtime->hr == 'ditolak' ? 'selected="selected"' : '' }}>Ditolak</option>
                        <option value='diterima' {{ $overtime->hr == 'diterima' ? 'selected="selected"' : '' }}>Diterima</option>
                        <option value='revisi' {{ $overtime->hr == 'revisi' ? 'selected="selected"' : '' }}>Revisi</option>
                    </select>
                    <div class="input-group-append">
                        <div class="input-group-text">
                        <span class="fas fa-check" style="width: 15px"></span>
                        </div>
                    </div>
                    <select class="form-control" name="status" disabled>
                        <option value='' {{ $overtime->status == '' ? 'selected="selected"' : '' }}>Status SPL</option>
                        <option value='ditolak' {{ $overtime->status == 'ditolak' ? 'selected="selected"' : '' }}>Ditolak</option>
                        <option value='diterima' {{ $overtime->status == 'diterima' ? 'selected="selected"' : '' }}>Diterima</option>
                    </select>
                    @endif
                </div>
                @endif

                <div class="input-group form-group">
                    <div class="input-group-append">
                        <div class="input-group-text">
                        <span style="width: 15px">A</span>
                        </div>
                    </div>
                    <input type="text" class="form-control" value="{{ $overtime->pemohon }}" readonly="readonly">
                    @if((Auth::user()->admin == '4')||(Auth::user()->admin == '10'))
                        <div class="input-group-append">
                            <div class="input-group-text">
                            <span style="width: 15px">H</span>
                            </div>
                        </div>
                        <input name="nmhr" type="text" class="form-control" value="{{ $overtime->nmhr }}" readonly="readonly">
                        <div class="input-group-append">
                            <div class="input-group-text">
                            <span style="width: 15px">M</span>
                            </div>
                        </div>
                        <input name="nmmanajer" type="text" class="form-control" value="@if($overtime->nmmanajer == ''){{ Auth::user()->name }} @else {{ $overtime->nmmanajer }} @endif"  readonly="readonly">                            
                    @elseif(Auth::user()->admin == '2' || Auth::user()->admin == '3')
                        <div class="input-group-append">
                            <div class="input-group-text">
                            <span style="width: 15px">H</span>
                            </div>
                        </div>
                        <input name="nmhr" type="text" class="form-control" value="@if($overtime->nmhr == ''){{ Auth::user()->name }} @else {{ $overtime->nmhr }} @endif" readonly="readonly">
                        <div class="input-group-append">
                            <div class="input-group-text">
                            <span style="width: 15px">M</span>
                            </div>
                        </div>
                        @if($overtime->divisi != 'Human Resources')
                        <input name="nmmanajer" type="text" class="form-control" value="{{ $overtime->nmmanajer }}" readonly="readonly">
                        @else
                        <input name="nmmanajer" type="text" class="form-control" value="@if($overtime->nmmanajer == ''){{ Auth::user()->name }} @else {{ $overtime->nmmanajer }} @endif" readonly="readonly">
                        @endif
                    @endif
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-block">Simpan</button>
                </div>

                <table class="table table-striped data-table display nowrap" width="100%">
                    <tr>
                        <th style="width:50px">No</th>
                        <th style="width:110px">Nik</th>
                        <th style="width:430px">Jabatan</th>
                        <th>Uraian Pekerjaan</th>
                        <th style="width:270px">SPK</th>
                        <th style="width:270px">No. SPK</th>
                        <th style="width:130px">Mulai</th>
                        <th style="width:130px">Akhir</th>
                        <th style="width:330px">Makan</th>
                    </tr>
                    @foreach($overtime->detail as $row)
                    <tr>
                        <td>{{ $loop->index + 1}}</td>
                        <td>{{$row->nik}}</td>
                        <td>{{$row->jabatan}}</td>
                        <td>{{$row->pekerjaan}}</td>
                        <td>{{$row->spk}}</td>
                        <td>{{$row->nospk}}</td>
                        <td>{{$row->mulai}}</td>
                        <td>{{$row->akhir}}</td>
                        <td>
                            <input type="hidden" name="id_detail[]" value="{{$row->id}}">
                            <select name="makan[{{$row->id}}]" class="form-control menu-makan" id="makan">
                                <option value=""></option>
                                @if($row->makan !== "" && $row->makan)
                                    @if(Str::contains($overtime->hide_menu_makan, "Padang") === FALSE)
                                    <optgroup label="Padang">
                                        <option value="Padang-Rendang" {{$row->makan == "Padang-Rendang" ? "selected" : ""}}>Rendang</option>
                                        <option value="Padang-Ayam Bakar" {{$row->makan == "Padang-Ayam Bakar" ? "selected" : ""}}>Ayam Bakar</option>
                                        <option value="Padang-Ikan" {{$row->makan == "Padang-Ikan" ? "selected" : ""}}>Ikan</option>
                                        <option value="Padang-Telur" {{$row->makan == "Padang-Telur" ? "selected" : ""}}>Telur</option>
                                    </optgroup>
                                    @endif
                                    @if(Str::contains($overtime->hide_menu_makan, "Pecel") === FALSE)
                                    <optgroup label="Pecel">
                                        <option value="Pecel-Ayam" {{$row->makan == "Pecel-Ayam" ? "selected" : ""}}>Ayam</option>
                                        <option value="Pecel-Lele" {{$row->makan == "Pecel-Lele" ? "selected" : ""}}>Lele</option>
                                        <option value="Pecel-Ayam Bakar" {{$row->makan == "Pecel-Ayam Bakar" ? "selected" : ""}}>Ayam Bakar</option>
                                    </optgroup>
                                    @endif
                                    @if(Str::contains($overtime->hide_menu_makan, "Mie Goreng") === FALSE)
                                    <option value="Mie Goreng" {{$row->makan == "Mie Goreng" ? "selected" : ""}}>Mie Goreng</option>
                                    @endif
                                    @if(Str::contains($overtime->hide_menu_makan, "Nasi Goreng") === FALSE)
                                    <option value="Nasi Goreng" {{$row->makan == "Nasi Goreng" ? "selected" : ""}}>Nasi Goreng</option>
                                    @endif
                                    @if(Str::contains($overtime->hide_menu_makan, "Kwetiau") === FALSE)
                                    <option value="Kwetiau" {{$row->makan == "Kwetiau" ? "selected" : ""}}>Kwetiau</option>
                                    @endif
                                    @if(Str::contains($overtime->hide_menu_makan, "Ayam Geprek") === FALSE)
                                    <option value="Ayam Geprek" {{$row->makan == "Ayam Geprek" ? "selected" : ""}}>Ayam Geprek</option>
                                    @endif
                                @endif
                            </select>
                        </td>
                    </tr>
                    @endforeach
                </table>
            </form>
        </div>
    </div>
@stop

@section('css')
@stop

@section('js')
    
@stop
