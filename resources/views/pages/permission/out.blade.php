<section>
                        <form class="example-form" id="example-form" method="POST" action="{{route('app.izin.save', ['type' => 'Keluar'])}}">
                            @csrf
                            <div class="form-group">
                                <label>Hari / Tanggal</label>
                                <input type="text" class="form-control" name="fromdate" id="fromdate" autocomplete="off">
                                <div class="text-danger" for="from">This is an error</div>
                            </div>
                            <div class="form-group">
                                <label>Tujuan Meninggalkan Tempat Kerja</label>
                                <textarea class="form-control" name="ket"></textarea>
                                <div class="text-danger" for="ket">This is an error</div>
                            </div>
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label>Jam Keluar</label>
                                        <input type="text" class="form-control" name="fromtime" id="fromtime" autocomplete="off">
                                        <div class="text-danger" for="time_from">This is an error</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label>Jam Masuk</label>
                                        <input type="text" class="form-control" name="totime" id="totime" autocomplete="off">
                                        <div class="text-danger" for="time_to">This is an error</div>
                                    </div>
                                </div>
                            </div>
                            <p>&nbsp;</p>
                        </form>
                        </section>
