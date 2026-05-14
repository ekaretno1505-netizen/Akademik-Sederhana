@extends('admin.layout.master')
@section('content')
    <section id="main-content">
      <section class="wrapper">
        <div class="row mt">
          <div class="col-md-12">
            <div class="content-panel">
              <table class="table table-striped table-advance table-hover">
                <h4>Data User</h4>
                <hr>
                  <div class="col-lg-8">
                     @if ($message = Session::get('sukses'))
                      <div class="alert alert-success alert-block">
                        <button type="button" class="close" data-dismiss="alert">×</button> 
                        <strong>{{ $message }}</strong>
                      </div>
                      @endif
               
                      @if ($message = Session::get('gagal'))
                      <div class="alert alert-danger alert-block">
                        <button type="button" class="close" data-dismiss="alert">×</button> 
                        <strong>{{ $message }}</strong>
                      </div>
                      @endif
                      
                    <a href="/input-data-pengguna" class="btn btn-success"> 
                    <i class="glyphicon glyphicon-plus"></i>
                    <span>Tambah Data</span>
                    </a>
                  </div>
                <thead>
                  <tr>
                     <th>No. </th>
                     <th>Nip</th>
                     <th>Nama Dosen</th>
                     <th>Email</th>
                     <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    @foreach($data_user as $n => $p)
                      <td>{{ $n+1 }}</td>
                      <td>{{ $p->dosen->nip }}</td>
                      <td>{{ $p->user->nama }}</td>
                      <td>{{ $p->user->email }}</td>
                      <td><a href="edit-data-pengguna/{{ $p->id }}" onclick="return confirm ('Anda Yakin Edit Data user Nip : {{ $p->dosen->nip }} ? ')" class="btn btn-primary btn-xs"><i class="fa fa-pencil"></i> </a> <a href="hapus-data-pengguna/{{ $p->id }}" onclick="return confirm ('Anda Yakin Hapus Data user Nip : {{ $p->dosen->nip }} ? ')" class="btn btn-danger btn-xs"><i class="fa fa-trash-o "></i></a></td>
                  </tr>

                 @endforeach
                </tbody>
              </table>
            </div>
            <!-- /content-panel -->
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