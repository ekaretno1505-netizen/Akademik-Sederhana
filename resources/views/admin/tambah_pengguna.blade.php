@extends('admin.layout.master')
@section('content')
   <section id="main-content">
      <section class="wrapper">
        <div class="row mt">
          <div class="col-lg-8">
              <div class="form-panel"> <h4>Tambah User</h4>
                  <form class="cmxform form-horizontal style-form" action="/proses-input-pengguna" method="post">
                     <?php date_default_timezone_set('Asia/Makassar');  ?>
                        <input type="hidden" name="_token" value="<?php echo csrf_token() ?>">
                        <input type="hidden" name="email_verified_at" value="<?php echo date("Y-m-d H:i:s"); ?>">
                        <input type="hidden" name="created_at" value="<?php echo date("Y-m-d H:i:s"); ?>">
                        <input type="hidden" name="updated_at" value="<?php echo date("Y-m-d H:i:s"); ?>">
                    <div class="form-group ">
                      <label class="control-label col-lg-2">Nip</label>
                      <div class="col-lg-10">
                        <select name="id" class="form-control">
                        @foreach($data_dosen as $item)
                          <option value="{{$item->nip}}">{{$item->nip}}</option>
                         @endforeach
                       </select>
                      </div>
                    </div>
                  <div class="form-group ">
                    <label class="control-label col-lg-2">Nama Dosen</label>
                    <div class="col-lg-10">
                      <input class="form-control " name="nama" placeholder="Nama.." required />
                    </div>
                  </div>
                  <div class="form-group ">
                    <label class="control-label col-lg-2">Email Dosen</label>
                    <div class="col-lg-10">
                      <input class="form-control " type = "email" name="email" placeholder="Email (ekaretno0099@gmail.com).." required />
                    </div>
                  </div>
                  <div class="form-group ">
                    <label class="control-label col-lg-2">Password</label>
                    <div class="col-lg-10">
                      <input class="form-control " type="Password" name="password" placeholder="Password.." required />
                    </div>
                  </div>
                  <div class="form-group ">
                    <label class="control-label col-lg-2">Remember</label>
                    <div class="col-lg-10">
                      <input class="form-control " name="remember_roken" placeholder="Password.." required />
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