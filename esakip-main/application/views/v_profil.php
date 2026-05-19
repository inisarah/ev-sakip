<!DOCTYPE html>
<html lang="en">

<body class="hold-transition sidebar-mini">
<div class="wrapper">
<script src="<?php echo base_url() ?>assets/plugins/jquery/jquery.min.js"></script>
	<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-">
          <div class="col-sm-5 col-7">
            <h1>Profil Unit Kerja</h1>
          </div>
          <div class="col-sm-7 col-5">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Profil Unit Kerja</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <div class="card">
             <div class="card-header d-flex p-0 col-md-12">
                 <ul class="nav nav-pills ml-3 p-3">
                  <li class="nav-item">
                <button type="button" class="btn btn-primary"  <?php if ($this->session->userdata('id_role')==4){echo "";}elseif ($this->session->userdata('id_role')==3){echo "hidden";} elseif ($this->session->userdata('id_role')==2){echo "hidden";} elseif ($this->session->userdata('id_role')==1){echo "";} else {echo "";}; ?> data-toggle="modal" data-target="#TambahData">
  					Tambah Data
				</button>
        </li>
        </ul>

              </div>
              
            


              <!-- /.card-header -->
              <div class="card-body table-responsive">
                <table id="table" style="width: 100%;" class="table table-bordered">
                  <thead class="thead-dark">
                    <tr>
                      <th class="text-center align-middle" style="width: 10px">No</th>
                      <th class="text-center align-middle">Nomor SK</th>
                      <th class="text-center align-middle" style="width: 120px">Tanggal SK</th>
                      <th class="text-center align-middle">Pemilik Risiko</th>
                      <th class="text-center align-middle" style="width: 120px">Selera Risiko</th>
                      <th class="text-center align-middle" >Koordinator Pengelola Risiko</th>
                      <th class="text-center align-middle" >Koordinator Pengendali Risiko</th>
                      <th class="text-center align-middle" style="width: 120px">Status Data</th>
                      <th class="text-center align-middle" colspan="3">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>

                  <?php
                  	 $no = 1;
                  	 foreach ($unit3 as $unt) : ?>
                    <tr>
                     	<td class="text-center"><?php echo $no++ ?> </td>
                    	<td><?php echo $unt['no_sk']; ?> </td>
                        <td class="text-center"><?php echo $unt['tgl_sk']; ?> </td>
                        <td><?php echo $unt['nm_pemilik_risiko']; ?> </td>
						<td class="text-center"><?php echo $unt['selera_risiko']; ?> </td>
						<td><?php echo $unt['nm_pengelola_risiko']; ?> </td>
						<td><?php echo $unt['nm_pengendali_intern']; ?> </td>
						<td class="text-center"><?php 
					
						  if ($unt['status_data'] == "0"){echo "Draft";} elseif ($unt['status_data'] == "1"){echo "Aktif";} else {echo "Tidak Aktif";}; ?>  </td>

                      	<td class="text-center align-middle" style="width: 30px"><div <?php 
          
                       if ($unt['status_data'] == "0"){echo "";} elseif ($unt['status_data'] == "1"){echo "";} else {echo "Hidden";}; ?> class= "btn btn-success btn-xs" data-toggle="modal" data-target="#EditData<?php echo $unt['id_profil']; ?>"><i class="fas fa-edit"></i></div></td>
                      	<td class="text-center align-middle" style="width: 30px"><div class= "btn btn-secondary btn-xs" data-toggle="modal" data-target="#DetailData<?php echo $unt['id_profil']; ?>"><i class="fas fa-search"></i></div></td>
                      	<td <?php 
              if ($unt['status_data'] == "0"){echo "";} elseif ($unt['status_data'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> class="text-center align-middle" style="width: 30px" onclick="javascript: return confirm('Anda Yakin Hapus?')"><?php echo anchor('profil/hapus/'.$unt['id_profil'], '<div class="btn btn-danger btn-xs"><i class="fas fa-trash"></i></div>') ?></td>

              

                <?php foreach ($mandiri as $pm) : ?>
                  
              <td <?php 
              if ($unt['status_data'] == "0"){echo "Hidden";} elseif ($unt['status_data'] == "1"){echo "";} else {echo "";}; ?> class="text-center align-middle" style="width: 30px"> <div <?php
                if ($unt['status_data'] == "0" && $pm['jawaban1'] == ""){echo "Hidden";} elseif ($unt['status_data'] == "1" && $pm['jawaban1'] != ""){echo "";} else {echo "Hidden";}; ?> class= "btn btn-primary btn-xs" data-toggle="modal" data-target="#EditData2<?php echo $unt['id_profil']; ?>"><i class="fas fa-upload"></i></div></td>
                      		<?php endforeach; ?>
            				
                    </tr>
                   <?php endforeach; ?>

                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
              <div class="card-footer clearfix">
                <ul class="pagination pagination-sm m-0 float-right">
                 
                </ul>
              </div>
            </div>
            <!-- /.card -->

            
          </div>
          <!-- /.col -->
          

        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->


	



<!-- Modal Tambah -->
<div class="modal fade" id="TambahData" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Tambah Profil</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        
        <?php echo form_open_multipart('profil/tambah_data'); ?>
        	 

            <input hidden type="text" name="id_unit" class="form-control" value="<?php echo $this->session->userdata('id_unit'); ?>">
            <input hidden type="text" name="tahun" class="form-control" value="<?php echo $this->session->userdata('tahun'); ?>">
            <input hidden type="text" name="periode" class="form-control" value="<?php echo $this->session->userdata('periode'); ?>">

        	<div class="row">
        	<div class="form-group col-md-4">
        		<label>Nomor SK</label>
        		<input required="" type="text" name="no_sk" class="form-control">
			</div>
			<div class="form-group col-md-4">
        		<label>Tanggal SK</label>
        		<input required="" type="date" name="tgl_sk" class="form-control">
        	</div>
        	<div class="form-group col-md-4">
        		<label>Nomor Telpon</label>
        		<input type="number" name="no_telp" class="form-control">
        	</div>
        	</div>
        	<div class="row">	
        	<div class="form-group col-md-4">
        		<label>Pemilik Risiko</label>
        		<input required="" type="text" name="nm_pemilik_risiko" class="form-control">
        	</div>
        	<div class="form-group col-md-4">
        		<label>NIP Pemilik Risiko</label>
        		<input type="number" name="nip_pemilik_risiko" class="form-control">
        	</div>
        	<div class="form-group col-md-4">
        		<label>Selera Risiko</label>
        		<input required="" type="number" name="selera_risiko" class="form-control">
 			</div>
        	</div>
        	<div class="row">
        	<div class="form-group col-md-4">
        		<label>Koordinator Pengelola Risiko</label>
        		<input required="" type="text" name="nm_pengelola_risiko" class="form-control">
        	</div>
        	<div class="form-group col-md-4">
        		<label>NIP Koordinator Pengelola Risiko</label>
        		<input type="number" name="nip_pengelola_risiko" class="form-control">
        	</div>
        	<div class="form-group col-md-4">
        		<label>Kontak</label>
        		<input type="number" name="kontak1" class="form-control">
        	</div>
        	</div>
        	<div class="row">
        	<div class="form-group col-md-4">
        		<label>Koordinator Pengendali Intern</label>
        		<input required="" type="text" name="nm_pengendali_intern" class="form-control">
        	</div>
        	<div class="form-group col-md-4">
        		<label>NIP Koordinator Pengendali Intern</label>
        		<input type="number" name="nip_pengendali_intern" class="form-control">
        	</div>
        	<div class="form-group col-md-4">
        		<label>Kontak</label>
        		<input type="number" name="kontak2" class="form-control">
        	</div>
        	<div class="form-group col-md-12">
        		<label>Upload SK</label>
        		<input required="" type="file" name="upload_sk" class="form-control">
        	</div>
        	</div>

        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save</button>
        	
        <?php echo form_close(); ?>
      </div>

      
    </div>
  </div>
</div>


<!-- Modal Edit -->
<?php $no = 0; 
foreach ($unit3 as $unt) : ?>
<div class="modal fade" id="EditData<?php echo $unt['id_profil']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog <?php 
          
              if ($unt['status_data'] == "0"){echo "modal-lg";} elseif ($unt['status_data'] == "1"){echo "modal-sm";} else {echo "modal-sm";}; ?>" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit Profil</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">

      	<?php echo form_open_multipart('profil/update_data'); ?>
       
        	 
        	<input type="hidden" name="id_profil" value="<?php echo $unt['id_profil']; ?>">

        	<div <?php 
          
              if ($unt['status_data'] == "0"){echo "";} elseif ($unt['status_data'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> class="row">
        	<div class="form-group col-md-4">
        		<label>Nomor SK</label>
        		<input  type="text" name="no_sk" class="form-control" value="<?php echo $unt['no_sk']; ?>" >
			</div>
			<div class="form-group col-md-4">
        		<label>Tanggal SK</label>
        		<input type="date" name="tgl_sk" class="form-control" value="<?php echo $unt['tgl_sk']; ?>">
        	</div>
        	<div class="form-group col-md-4">
        		<label>Nomor Telpon</label>
        		<input type="number" name="no_telp" class="form-control" value="<?php echo $unt['no_telp']; ?>" >
        	</div>
        	</div>
        	<div <?php 
          
              if ($unt['status_data'] == "0"){echo "";} elseif ($unt['status_data'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> class="row">	
        	<div class="form-group col-md-4">
        		<label>Pemilik Risiko</label>
        		<input type="text" name="nm_pemilik_risiko" class="form-control" value="<?php echo $unt['nm_pemilik_risiko']; ?>" >
        	</div>
        	<div class="form-group col-md-4">
        		<label>NIP Pemilik Risiko</label>
        		<input type="number" name="nip_pemilik_risiko" class="form-control" value="<?php echo $unt['nip_pemilik_risiko']; ?>" >
        	</div>
        	<div class="form-group col-md-4">
        		<label>Selera Risiko</label>
        		<input type="number" name="selera_risiko" class="form-control" value="<?php echo $unt['selera_risiko']; ?>">
 			</div>
        	</div>
        	<div <?php 
          
              if ($unt['status_data'] == "0"){echo "";} elseif ($unt['status_data'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> class="row">
        	<div class="form-group col-md-4">
        		<label>Koordinator Pengelola Risiko</label>
        		<input type="text" name="nm_pengelola_risiko" class="form-control" value="<?php echo $unt['nm_pengelola_risiko']; ?>">
        	</div>
        	<div class="form-group col-md-4">
        		<label>NIP Koordinator Pengelola Risiko</label>
        		<input type="number" name="nip_pengelola_risiko" class="form-control" value="<?php echo $unt['nip_pengelola_risiko']; ?>" >
        	</div>
        	<div class="form-group col-md-4">
        		<label>Kontak</label>
        		<input type="number" name="kontak1" class="form-control" value="<?php echo $unt['kontak1']; ?>" >
        	</div>
        	</div>
        	<div <?php 
          
              if ($unt['status_data'] == "0"){echo "";} elseif ($unt['status_data'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> class="row">
        	<div class="form-group col-md-4">
        		<label>Koordinator Pengendali Intern</label>
        		<input type="text" name="nm_pengendali_intern" class="form-control" value="<?php echo $unt['nm_pengendali_intern']; ?>" >
        	</div>
        	<div class="form-group col-md-4">
        		<label>NIP Koordinator Pengendali Intern</label>
        		<input type="number" name="nip_pengendali_intern" class="form-control" value="<?php echo $unt['nip_pengendali_intern']; ?>">
        	</div>
        	<div class="form-group col-md-4">
        		<label>Kontak</label>
        		<input type="number" name="kontak2" class="form-control" value="<?php echo $unt['kontak2']; ?>" >
        	</div>
          </div>
          <div  class="row">
        	<div class="form-group <?php 
          
              if ($unt['status_data'] == "0"){echo "col-md-4";} elseif ($unt['status_data'] == "1"){echo "col-md-6";} else {echo "col-md-6";}; ?>">
     		 <label for="inputState">Status Data</label>
      			<select id="inputState" name="status_data" class="form-control" value="<?php 
					
						  if ($unt['status_data'] == "0"){echo "Draft";} elseif ($unt['status_data'] == "1"){echo "Aktif";} else {echo "Tidak Aktif";}; ?>">
        		
        		<option hidden="true" value="<?php echo $unt['status_data']; ?>"><?php 
						  if ($unt['status_data'] == "0"){echo "Draft";} elseif ($unt['status_data'] == "1"){echo "Aktif";} else {echo "Tidak Aktif";}; ?></option>
        		<option <?php 
          
              if ($unt['status_data'] == "0"){echo "";} elseif ($unt['status_data'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> value="0">Draft</option>
        		<option value="1">Aktif</option>
        		<option value="2">Tidak Aktif</option>
      			</select>
            </div>
   				 </div>
           
        	

        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save</button>
        	
      <?php echo form_close(); ?>
      </div>

      
    </div>
  </div>
</div>
<?php endforeach; ?>


<!-- Modal Edit Asersi-->
<?php $no = 0; 
foreach ($unit3 as $unt) : ?>
<div class="modal fade" id="EditData2<?php echo $unt['id_profil']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog <?php 
          
              if ($unt['status_data'] == "0"){echo "modal-lg";} elseif ($unt['status_data'] == "1"){echo "modal-sm";} else {echo "modal-sm";}; ?>" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Upload Asersi</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">

        <?php echo form_open_multipart('profil/update_data2'); ?>
       
           
          <input type="hidden" name="id_profil" value="<?php echo $unt['id_profil']; ?>">

          
            
            <div class="form-group col-md-12">
            <label>Upload Asersi</label>
            <input type="file" name="upload_asersi" class="form-control" value="<?php echo $unt['upload_asersi']; ?>">
          </div>
           </div>
           
          

        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save</button>
          
      <?php echo form_close(); ?>
      </div>

      
    </div>
  </div>
</div>
<?php endforeach; ?>



<!-- Modal Detail -->
<?php $no = 0; 
foreach ($unit3 as $unt) : ?>
<div class="modal fade" id="DetailData<?php echo $unt['id_profil']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Detail Profil</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
         <div class="container-fluid">
        	
        	<div class="row">
        	<div class="col-md-4">
        		<label>Nomor SK</label>
        		 <input type="text" readonly name="no_sk" class="form-control" value="<?php echo $unt['no_sk']; ?>">
			</div>
			<div class="form-group col-md-4">
        		<label>Tanggal SK</label>
        		<input type="date" readonly name="tgl_sk" class="form-control" value="<?php echo $unt['tgl_sk']; ?>">
        	</div>
        	<div class="form-group col-md-4">
        		<label>Nomor Telpon</label>
        		<input type="text" readonly name="no_telp" class="form-control" value="<?php echo $unt['no_telp']; ?>">
        	</div>
        	</div>
        	<div class="row">	
        	<div class="form-group col-md-4">
        		<label>Pemilik Risiko</label>
        		<input type="text" readonly name="nm_pemilik_risiko" class="form-control" value="<?php echo $unt['nm_pemilik_risiko']; ?>">
        	</div>
        	<div class="form-group col-md-4">
        		<label>NIP Pemilik Risiko</label>
        		<input type="text" readonly name="nip_pemilik_risiko" class="form-control" value="<?php echo $unt['nip_pemilik_risiko']; ?>">
        	</div>
        	<div class="form-group col-md-4">
        		<label>Selera Risiko</label>
        		<input type="text" readonly name="selera_risiko" class="form-control" value="<?php echo $unt['selera_risiko']; ?>">
 			</div>
        	</div>
        	<div class="row">
        	<div class="form-group col-md-4">
        		<label>Koordinator Pengelola Risiko</label>
        		<input type="text" readonly name="nm_pengelola_risiko" class="form-control" value="<?php echo $unt['nm_pengelola_risiko']; ?>">
        	</div>
        	<div class="form-group col-md-4">
        		<label>NIP Koordinator Pengelola Risiko</label>
        		<input type="text" readonly name="nip_pengelola_risiko" class="form-control" value="<?php echo $unt['nip_pengelola_risiko']; ?>">
        	</div>
        	<div class="form-group col-md-4">
        		<label>Kontak</label>
        		<input type="text" readonly name="kontak1" class="form-control" value="<?php echo $unt['kontak1']; ?>">
        	</div>
        	</div>
        	<div class="row">
        	<div class="form-group col-md-4">
        		<label>Koordinator Pengendali Intern</label>
        		<input type="text" readonly name="nm_pengendali_intern" class="form-control" value="<?php echo $unt['nm_pengendali_intern']; ?>">
        	</div>
        	<div class="form-group col-md-4">
        		<label>NIP Koor. Pengendali Intern</label>
        		<input type="text" readonly name="nip_pengendali_intern" class="form-control" value="<?php echo $unt['nip_pengendali_intern']; ?>">
        	</div>
        	<div class="form-group col-md-4">
        		<label>Kontak</label>
        		<input type="text" readonly name="kontak2" class="form-control" value="<?php echo $unt['kontak2']; ?>">
        	</div>
        	
        	<div class="form-group col-md-4">
        		<label>Status Data</label>
        		<input type="text" readonly name="status_data" class="form-control" value="<?php 
					
						  if ($unt['status_data'] == "0"){echo "Draft";} elseif ($unt['status_data'] == "1"){echo "Aktif";} else {echo "Tidak Aktif";}; ?>">
        	</div>
        	<div class="form-group col-md-4">
        		<label>Preview SK</label>
        		<a  role="button" href="../assets/upload_sk/<?php echo $unt['upload_sk']; ?>" target="_blank" name="upload_sk" title="<?php echo $unt['upload_sk']; ?>" class="form-control text-truncate"><?php echo $unt['upload_sk']; ?></a>
        	
        	</div>
          <div class="form-group col-md-4">
            <label>Preview Asersi</label>
            <a  role="button" href="../assets/upload_asersi/<?php echo $unt['upload_asersi']; ?>" target="_blank" name="upload_asersi" title="<?php echo $unt['upload_asersi']; ?>" class="form-control text-truncate"><?php echo $unt['upload_asersi']; ?></a>
          
          </div>
        	</div>

        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        
        	 
        </div>

      </div>

      
    </div>
  </div>
</div>
<?php endforeach; ?>



<!-- <script type="text/javascript">
    var table;
    $(document).ready(function() {
 
        //datatables
        table = $('#table').DataTable({ 
 
            "processing": true, 
            "serverSide": true, 
            "order": [], 
             
            "ajax": {
                "url": "<?php echo site_url()?>profil/get_data_user",
                "type": "POST"
            },
 
             
            "columnDefs": [
            { 
                "targets": [ 0 ], 
                "orderable": false, 
            },
            ],
        "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
        }).buttons().container().appendTo('#table_wrapper .col-md-6:eq(0)');
    table.rows().invalidate().draw();
 
    });
 
</script> -->
</body>
</html>




