@extends('admin.layout.master')
@section('content')
   <section id="main-content">
      <section class="wrapper">
        <div class="row mt">
          <div class="col-lg-12">
                <div class="form-panel"> <h4>Tambah Dosen</h4>
                <form class="cmxform form-horizontal style-form" action="/proses-input-dosen" method="post">
                  <?php date_default_timezone_set('Asia/Makassar');  ?>
                  <input type="hidden" name="_token" value="<?php echo csrf_token() ?>">
                  <input type="hidden" name="created_at" value="<?php echo date("Y-m-d H:i:s"); ?>">
                  <input type="hidden" name="updated_at" value="<?php echo date("Y-m-d H:i:s"); ?>">            
                  <div class="form-group ">
                    <label class="control-label col-lg-2"> Nip</label>
                    <div class="col-lg-10">
                      <input class=" form-control" name="nip" placeholder="Nip.." minlength="2" type="text" required />
                    </div>
                  </div>
                  <div class="form-group">
                  <label class="control-label col-lg-2">Program Studi</label>
                  <div class="col-md-3 col-xs-11">
                       <select name="prodi" class="form-control">
                         <option value="Sistem Informasi">Sistem Informasi</option>
                         <option value="Teknik Informatika">Teknik Informatika</option>
                         <option value="Teknik Sipil">Teknik Sipil</option>
                         <option value="Arsitektur">Arsitektur</option>
                         <option value="Teknik Kimia">Teknik Kimia</option>
                       </select>
                  </div>
                </div>
                  <div class="form-group">
                    <div class="col-lg-offset-2 col-lg-10">
                      <button class="btn btn-theme" type="submit">Save</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          <!-- /col-md-12 -->
        </div>
        <!-- /row -->
      </section>
    </section>
    <!-- /MAIN CONTENT -->
    <!--main content end-->
    <!--footer start-->
@stop