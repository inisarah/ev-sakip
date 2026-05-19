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
            <h1>Dokumen Utama</h1>
          </div>
          <div class="col-sm-7 col-5">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dokumen Utama</li>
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

                   <div <?php if($this->session->userdata('id_unit') == ""){echo "hidden";}else{echo "";}; ?> class="col-">
                 <?php if (($this->session->userdata('id_role') == 4 || $this->session->userdata('id_role') == 1) && !empty($loadtu)): ?>
                 <?php  foreach ($loadtu as $load): ?>
                <button type="button" class="btn btn-primary" <?php if($load['id_dokumen'] == ""){echo "";} elseif($load['id_dokumen'] != ""){echo "disabled";}  else {echo "disabled";}; ?>
                      data-toggle="modal" data-target="<?php if($load['id_dokumen'] == ""){echo "#TambahData";} elseif($load['id_dokumen'] != ""){echo "#";}  else {echo "#";}; ?>">
            Tambah Data
        </button>
                    <?php endforeach; ?>
                    <?php endif; ?>
                    </div>
            </li>
                </ul>
             
              </div>
              
            


              <!-- /.card-header -->
              <div class="card-body table-responsive">
                <table id="table" style="width: 100%;" class="table table-bordered">
                  <thead class="thead-dark">
                    <tr>
                      <th class="text-center align-middle" style="width: 10px">No</th>
                      <th class="text-center align-middle" >Unit</th>
                      <th class="text-center align-middle"  style="width: 120px">Renstra</th>
                      <th class="text-center align-middle"  style="width: 120px">PK</th>
                      <th class="text-center align-middle"  style="width: 120px">RKA</th>
                      <th class="text-center align-middle"  style="width: 120px">Lkj <?= $tahun-1?></th>
                      <th class="text-center align-middle"  style="width: 120px">Lkj Tw 1 <?= $tahun?></th>
                      <th class="text-center align-middle"  style="width: 120px">Lkj Tw 2 <?= $tahun?></th>
                      <th class="text-center align-middle" colspan="2" style="width: 120px">Laporan SA Final <?php echo $this->session->userdata('tahun'); ?></th>
                      <th class="text-center align-middle" style="width: 120px">Status SA</th>
                      <th class="text-center align-middle"  >Aksi</th>
                    </tr>
                  </thead>
                  <tbody>

                  <?php
                  	 $no = 1;
                  	 foreach ($unit3 as $unt) : ?>
                    <tr>
                     	<td class="text-center"><?php echo $no++ ?> </td>
                    	<td class="text-center" style="width: 120px"><?php echo $unt['kd_unit']; ?></td>
                      <td class="text-center" style="width: 120px" colspan="6">Renstra, Perkin,Lkj dan Rencana Aksi dapat diuploadkan pada aplikasi <a href="https://esr.menpan.go.id/" target="_blank">e-SAKIP REVIU</a> dan Website Unit Kerja</td>

						            <td class="text-center align-middle" style="width: 30px">
                          <?php if ($unt['status_data'] == "0"): ?>
                          <div class= "btn btn-primary btn-xs" data-toggle="modal" data-target="#EditDatalap<?php echo $unt['id_dokumen']; ?>">Upload</div>
                       <?php endif; ?>
                     </td>

                     <td class="text-center align-middle" style="width: 30px">
                      <?php if ($unt['dok_lap'] != ""): ?>
                      <a class= "btn btn-secondary btn-xs" href="../assets/laporan/<?php echo $unt['dok_lap']; ?>" target="_blank">Preview</a>
                      <?php endif; ?>
                     </td>
						     
                  <td class="text-center"><?php 
						       if ($unt['status_data'] == "0"){echo "Draft";} elseif ($unt['status_data'] == "1"){echo "Final";} else {echo "";}; ?></td>

                        <td class="text-center align-middle" style="width: 30px">
                          <?php if ($unt['status_data'] == "0" && ($this->session->userdata('id_role') == 1 || $this->session->userdata('id_role') == 4)): ?>
                          <?php if ($unt['dok_lap'] != ""): ?>
                          <div class= "btn btn-success btn-xs" data-toggle="modal" data-target="#EditData<?php echo $unt['id_dokumen']; ?>"><i class="fas fa-edit"></i></div>
                       <?php endif; ?>
                        <?php endif; ?>
                     </td>
                      
                         
                      		
            				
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
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Tambah Dokumen Utama</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        
        <?php echo form_open_multipart('dokumen/tambah_data'); ?>
        	 

            <input hidden type="text" name="id_unit" class="form-control" value="<?php echo $this->session->userdata('id_unit'); ?>">
            <input hidden type="text" name="tahun" class="form-control" value="<?php echo $this->session->userdata('tahun'); ?>">
            

        
        	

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
<div class="modal fade" id="EditData<?php echo $unt['id_dokumen']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Ubah Status SA</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">

      	<?php echo form_open_multipart('dokumen/update_data'); ?>
       
        	 
        	<input type="hidden" name="id_dokumen" value="<?php echo $unt['id_dokumen']; ?>">

        	
        	
          <div  class="row">
        	<div class="form-group col-md-12">
     		 <label for="inputState">Status SA</label>
      			<select id="inputState" name="status_data" class="form-control" value="<?php 
						  if ($unt['status_data'] == "0"){echo "Draft";} elseif ($unt['status_data'] == "1"){echo "Final";} else {echo "";}; ?>">
        		<option hidden="true" value="<?php echo $unt['status_data']; ?>"><?php 
						  if ($unt['status_data'] == "0"){echo "Draft";} elseif ($unt['status_data'] == "1"){echo "Final";} else {echo "";}; ?></option>
        		<option value="0">Draft</option>
        		<option value="1">Final</option>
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


<!-- Modal Edit Laporan-->
<?php $no = 0; 
foreach ($unit3 as $unt) : ?>
<div class="modal fade" id="EditDatalap<?php echo $unt['id_dokumen']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Laporan SA</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">

        <?php echo form_open_multipart('dokumen/update_data2'); ?>
       
           
          <input type="hidden" name="id_dokumen" value="<?php echo $unt['id_dokumen']; ?>">

          
            <div class="row">
            <div class="form-group col-md-12">
            <label>Upload Laporan SA</label>
            <input type="file" name="dok_lap" class="form-control" value="<?php echo $unt['dok_lap']; ?>">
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




</body>
</html>




