<section>
                        <form class="example-form" id="example-form" method="POST" action="{{route('app.izin.save', ['type' => 'Cuti'])}}">
                            @csrf
                            <div class="form-group">
                                <label for="confirm">Tanggal</label>
                                <div class="row">
                                    <div class="col-md-4">
                                        <label for="confirm">Dari</label>
                                        <input type="text" class="form-control" name="fromdate" id="fromdate" autocomplete="off">
                                        <div class="text-danger" for="from">This is an error</div>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="confirm">Sampai</label>
                                        <input type="text" class="form-control" name="todate" id="todate" autocomplete="off">
                                        <div class="text-danger" for="to">This is an error</div>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="confirm">Jumlah</label>
                                        <div class="input-group mb-2">
                                            <input type="text" class="form-control" name="days">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">Hari</div>
                                            </div>
                                            <div class="text-danger" for="days">This is an error</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Masuk Kembali</label>
                                <input type="text" class="form-control" name="date_enter" id="date_enter" autocomplete="off">
                                <div class="text-danger" for="date_enter">This is an error</div>
                            </div>
                            <div class="form-group">
                                <label>Keperluan</label>
                                <input type="text" class="form-control" name="ket" autocomplete="off">
                                <div class="text-danger" for="ket">This is an error</div>
                            </div>
                            <div class="form-group row">
                                <label>Pekerjaan Yang Sedang Dikerjakan Saat Ini:</label>
                                <div class="col-md-12">
                                    <!-- <label class="sr-only">Username</label> -->
                                    <div class="input-group mb-2">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">1.</div>
                                        </div>
                                        <input type="text" class="form-control" name="work1">
                                        <div class="text-danger" for="work1">This is an error</div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <!-- <label class="sr-only">Username</label> -->
                                    <div class="input-group mb-2">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">2.</div>
                                        </div>
                                        <input type="text" class="form-control" name="work2">
                                        <div class="text-danger" for="work2">This is an error</div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <!-- <label class="sr-only">Username</label> -->
                                    <div class="input-group mb-2">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">3.</div>
                                        </div>
                                        <input type="text" class="form-control" name="work3">
                                        <div class="text-danger" for="work3">This is an error</div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <!-- <label class="sr-only">Username</label> -->
                                    <div class="input-group mb-2">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">4.</div>
                                        </div>
                                        <input type="text" class="form-control" name="work4">
                                            <div class="text-danger" for="work4">This is an error</div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Selama Cuti, Pekerjaan Tersebut Akan Dikerjakan Oleh Saudara/i</label>
                                <input type="text" class="form-control" name="work_replacement" autocomplete="off">
                                <div class="text-danger" for="work_replacement">This is an error</div>
                            </div>
                            <p>&nbsp;</p>
                        </form>
                        </section>
