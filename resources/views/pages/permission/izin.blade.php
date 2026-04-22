                        <section>
                        <form class="example-form" id="example-form" method="POST" action="{{route('app.izin.save', ['type' => 'Izin'])}}">
                            @csrf
                            
                            <div class="form-group">
                                <label class="form-label">Type Izin</label>
                                <div class="text-danger" for="izin">This is an error which should be below the radio group</div>
                                @foreach($typeIzin as $type)
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="izin" value="{{$type->id}}">
                                    <label class="form-check-label">{{$type->type}}</label>
                                </div>
                                @endforeach
                            </div>
                            <div class="form-group">
                                <label>Tanggal / Sampai Dengan</label>
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>Dari</label>
                                        <input type="text" class="form-control" id="fromdate" name="fromdate" autocomplete="off">
                                        <div class="text-danger" style="margin-top: 0.5em;" for="from">This is an error</div>
                                    </div>
                                    <div class="col-md-3">
                                        <label>Jam</label>
                                        <input type="text" class="form-control" id="fromtime" name="fromtime" autocomplete="off">
                                        <div class="text-danger" style="margin-top: 0.5em;" for="time_from">This is an error</div>
                                    </div>
                                    <div class="col-md-3">
                                        <label>Sampai</label>
                                        <input type="text" class="form-control" id="todate" name="todate" autocomplete="off">
                                        <div class="text-danger" style="margin-top: 0.5em;" for="to">This is an error</div>
                                    </div>
                                    <div class="col-md-3">
                                        <label>Jam</label>
                                        <input type="text" class="form-control" id="totime" name="totime" autocomplete="off">
                                        <div class="text-danger" style="margin-top: 0.5em;" for="time_to">This is an error</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Dikarenakan</label>
                                <div class="text-danger" for="ket">This is an error</div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="ket" value="Sakit">
                                            <label class="form-check-label">Sakit</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="ket" value="Pernikahan">
                                            <label class="form-check-label">Pernikahan</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="ket" value="Dinas Luar Kota">
                                            <label class="form-check-label">Dinas Luar Kota</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="ket" value="Keluarga">
                                            <label class="form-check-label">Keluarga</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="ket" value="Check Up">
                                            <label class="form-check-label">Check Up</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="ket" value="Dinas Luar Kantor">
                                            <label class="form-check-label">Dinas Luar Kantor</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="ket" value="Lainnya">
                                            <label class="form-check-label">Lainnya</label>
                                            <div class="form-group">
                                                <input id="ket_lainnya" name="ket_lainnya" type="text" class="required form-control" value="">
                                                <div class="text-danger" style="margin-top: 0.5em;" for="ket_lainnya">This is an error</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="divUpload">
                                <div class="form-group">
                                    <label>Upload File Pendukung / Surat Keterangan</label>
                                    <input id="file" type="file" name="file">
                                    <div class="text-danger" style="margin-top: 0.5em;" for="file">This is an error</div>
                                </div>
                            </div>
                            <p>&nbsp;</p>
                        </form>
                        </section>
