@extends('admin.layout.master')
@section('content')
   <section id="main-content">
      <section class="wrapper">
        <div class="row mt">
          <div class="col-lg-8">
              <div class="form-panel"> <h4>Tambah Mengajar</h4>
                  <form class="cmxform form-horizontal style-form" action="/proses-edit-pengguna" method="post">
                     <?php date_default_timezone_set('Asia/Makassar');  ?>
                <input type="hidden" name="id" value="{{ $data_user->id }}">
                <input type="hidden" name="_token" value="<?php echo csrf_token() ?>">
                <input type="hidden" name="updated_at" value="<?php echo date("Y-m-d H:i:s"); ?>">
                  <div class="form-group ">
                    <label class="control-label col-lg-2">Nama Dosen</label>
                    <div class="col-lg-10">
                      <input class="form-control " value="{{ $data_user->nama }}" name="nama" placeholder="Nama.." required />
                    </div>
                  </div>
                  <div class="form-group ">
                    <label class="control-label col-lg-2">Email Dosen</label>
                    <div class="col-lg-10">
                      <input class="form-control " value="{{ $data_user->email }}" type = "email" name="email" placeholder="Email (ekaretno0099@gmail.com).." required />
                    </div>
                  </div>
                    <div class="form-group">
                      <div class="col-lg-offset-2 col-lg-10">
                        <button class="btn btn-theme" type="submit">Simpan</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
          <!-- /col-md-12 -->
        <!-- /row -->
      </section>
    </section>
    <!-- /MAIN CONTENT -->
    <!--main content end-->
    <!--footer start-->
@stop