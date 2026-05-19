<!DOCTYPE html>
<html lang="en">

<body>

	<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-">
          <div class="col-sm-5 col-7">
            <h1>Penilaian Mandiri</h1>
          </div>
          <div class="col-sm-7 col-5">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Penilaian Mandiri</li>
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
              <div class="card-header">
                <div class="col-">
               <?php
                     foreach ($penilaian_mandiri as $pm): ?>
                 <?php endforeach; ?>
                
                    
                      <div type="button" class="btn btn-primary <?php 
          
              if ($pm['status_data1'] == "0"){echo "";} elseif ($pm['status_data1'] == "1"){echo "disabled";} else {echo "disabled";}; ?>" data-toggle="modal" data-target="<?php 
          
              if ($pm['status_data1'] == "0"){echo "#StatusData";} elseif ($pm['status_data1'] == "1"){echo "";} else {echo "";}; ?>">Status Data: <?php 
          
              if ($pm['status_data1'] == "0"){echo "Draft";} elseif ($pm['status_data1'] == "1"){echo "Final";} else {echo "Tidak Aktif";}; ?>
                 </div>
                    
                    </div>
              </div>
              <!-- /.card-header -->

              
              <!--   <tr class="expandable-body">
                      <td> 
                        <div class="p-0" style="">
                          <table class="table table-hover">
                            
                            <tbody>
                                  <?php
                                 $no = 0;
                                 foreach ($komponen as $kom): ?>
                              <tr data-widget="expandable-table" aria-expanded="false">
                                <td>
                                  <i class="expandable-table-caret fas fa-caret-right fa-fw" ></i>
                                   <?php echo $kom['kd_komponen']; ?>  <?php echo $kom['uraian_komponen']; ?>
                                </td>
                              </tr>
                              
                              <tr class="expandable-body d-none" >
                                <td> 
                                  <div class="p-0" style="display: none;" >
                                    <table class="table table-hover">
                                      <tbody>
                                           <?php
                                     $no = 0;
                                         foreach ($subkomponen as $skom): ?>
                                        <tr>
                                          <td class="text-center"><?php echo $kom['kd_komponen']; ?>.<?php echo $skom['kd_subkomponen']; ?> </td>
                                          <td ><?php echo $skom['uraian_subkomponen']; ?>
                                            
                                          </td>
                                        </tr>
                                         <?php endforeach; ?> 
                                         
                                     

                                      </tbody>

                                    </table>
                                     
                                  </div>
                                 
                                </td>

                              </tr>
                              
                              <?php endforeach; ?>
                              
                            </tbody>
                          </table>
                        </div>
                         
                      </td>
                    </tr> -->
                    

              <div class="card-body table-responsive">

                <div class="dataTables_wrapper dt-bootstrap4">
                  <div class="row">
                    <div class="row col-md-12" >
                <table class="table table-bordered table-striped table-hover">
                  <thead class="thead-dark">
                    <tr>
                      <th class="text-center align-middle" style="width: 10px">No</th>
                      <th class="text-center align-middle" style="word-wrap: break-word; width: 100px">Aspek yang Dinilai</th>
                      <th class="text-center align-middle">Panduan Jawaban</th>
                      <th class="text-center align-middle" style="width: 100px">Jawaban</th>
                      <th class="text-center align-middle">Penjelasan Jawaban</th>
                      <th class="text-center align-middle" style="width: 50px">Link Bukti</th>
                      <!-- <th class="text-center align-middle" style="width: 120px">Status Data</th> -->
                      <th class="text-center align-middle" colspan="1">Aksi</th>
                    </tr>
                  </thead>

                  <tbody>
                    
                    <!-- 
                  	  <div class="accordion" id="bagian1">
                        <div class="card">
                      <div class="card-header" id="header1">
                     <?php
                     foreach ($komponen as $kom): ?>
                      <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapse1<?php echo $kom['id_komponen']; ?>"><h5>
                        <?php echo $kom['uraian_komponen']; ?>
                      </h5>
                      </button>  
                    <?php endforeach; ?> 
                         </div><?php
                     foreach ($subkomponen as $skom): ?>
                      <div id="collapse1<?php echo $skom['id_komponen']; ?>" class="collapse" aria-labelledby="header1" data-parent="#bagian1">
                        <div class="card-body">
                          <?php echo $skom['uraian_subkomponen']; ?>
                        </div>
                  
                      </div>
                       <?php endforeach; ?>
                    </div>
                       
                  </div>
                   <div class="accordion" id="bagian2">
                        <div class="card">
                      <div class="card-header" id="header2">
                     <?php
                     foreach ($komponen as $kom): ?>
                      <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapse2<?php echo $kom['id_komponen']; ?>"><h5>
                        <?php echo $kom['uraian_komponen']; ?>
                      </h5>
                      </button>  
                    <?php endforeach; ?> 
                         </div><?php
                     foreach ($subkomponen as $skom): ?>
                      <div id="collapse2<?php echo $skom['id_komponen']; ?>" class="collapse" aria-labelledby="header2" data-parent="#bagian2">
                        <div class="card-body">
                          <?php echo $skom['uraian_subkomponen']; ?>
                        </div>
                  
                      </div>
                       <?php endforeach; ?>
                    </div>
                       
                  </div>
                   
                  -->
                  
                    
                 
               

                      <?php
                     $no = 1;
                     foreach ($penilaian_mandiri as $pm): ?>
                    <tr>
                     	<td class="text-center"><?php echo $no++ ?> </td>
                    	<td class="word_wrap" style="width: 350px" ><?php echo $pm['uraian_aspek']; ?> </td>
                        <td style="width: 350px"><?php echo $pm['panduan']; ?> </td>
                        <td <?php 
          
              if ($pm['opsi5'] == "0"){echo "";} elseif ($pm['opsi3'] == "0.5"){echo "";} elseif ($pm['opsi1'] == "1"){echo "";} elseif ($pm['opsi4'] == "0.33"){echo "";} elseif ($pm['opsi2'] == "0.66"){echo "";} else {echo "hidden";}; ?> class="text-center align-middle" style="width: 50px"><?php 
          
              if ($pm['jawaban1'] == "0"){echo "Tidak";} elseif ($pm['jawaban1'] == "0.5"){echo "Sebagian";} elseif ($pm['jawaban1'] == "1"){echo "Ya";} elseif ($pm['jawaban1'] == "0.33"){echo "Sebagian Kecil";} elseif ($pm['jawaban1'] == "0.66"){echo "Sebagian Besar";} else {echo "";}; ?> </td>

              <td <?php 
          
              if ($pm['opsi5'] == "0"){echo "hidden";} elseif ($pm['opsi3'] == "0.5"){echo "hidden";} elseif ($pm['opsi1'] == "1"){echo "hidden";} elseif ($pm['opsi4'] == "0.33"){echo "hidden";} elseif ($pm['opsi2'] == "0.66"){echo "hidden";} else {echo "";}; ?> class="text-center align-middle" style="width: 50px"><?php echo $pm['jawaban1']; ?><?php 
          
              if ($pm['bobot'] == ""){echo "";} else {echo "%";}; ?></td>

						<td style="width: 350px"><?php echo $pm['uraian_jawaban1']; ?> </td>
						<td class="text-truncate align-middle" style="max-width: 200px;" style="width: 200px"><a href="<?php echo $pm['link_bukti']; ?>"><?php echo $pm['link_bukti']; ?></a></td>
						<!-- <td class="text-center" style="width: 50px"><?php 
					
						  if ($pm['status_data1'] == "0"){echo "Draft";} elseif ($pm['status_data1'] == "1"){echo "Aktif";} else {echo "Tidak Aktif";}; ?>  </td> -->

                      	<td class="text-center align-middle" style="width: 30px"><div <?php 
          
              if ($pm['status_data1'] == "0"){echo "";} elseif ($pm['status_data1'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
          
              if ($pm['bobot'] == ""){echo "hidden";} else {echo "";}; ?> class= "btn btn-success btn-xs" data-toggle="modal" data-target="#EditData<?php echo $pm['id_pm']; ?>"><i class="fas fa-edit"></i></div></td>
                      	<!--  <td class="text-center" style="width: 30px"><div class= "btn btn-secondary btn-xs" data-toggle="modal" data-target="#DetailData<?php echo $pm['id_profil']; ?>"><i class="fas fa-search"></i></div></td>
                      	<td class="text-center" style="width: 30px" onclick="javascript: return confirm('Anda Yakin Hapus?')"><?php echo anchor('pm/hapus/'.$pm['id_profil'], '<div class="btn btn-danger btn-xs"><i class="fas fa-trash"></i></div>') ?></td> -->
                      		
            				
                   </tr>
                   <?php endforeach; ?>

                  </tbody>
                </table>


                  </div>
              </div>
            </div>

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


	



<!-- Modal Tambah 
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
        
        <?php echo form_open_multipart('pm/tambah_data'); ?>
        	 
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
        		<input type="text" name="no_telp" class="form-control">
        	</div>
        	</div>
        	<div class="row">	
        	<div class="form-group col-md-4">
        		<label>Pemilik Risiko</label>
        		<input required="" type="text" name="nm_pemilik_risiko" class="form-control">
        	</div>
        	<div class="form-group col-md-4">
        		<label>NIP Pemilik Risiko</label>
        		<input type="text" name="nip_pemilik_risiko" class="form-control">
        	</div>
        	<div class="form-group col-md-4">
        		<label>Selera Risiko</label>
        		<input required="" type="text" name="selera_risiko" class="form-control">
 			</div>
        	</div>
        	<div class="row">
        	<div class="form-group col-md-4">
        		<label>Pengelola Risiko</label>
        		<input required="" type="text" name="nm_pengelola_risiko" class="form-control">
        	</div>
        	<div class="form-group col-md-4">
        		<label>NIP Pengelola Risiko</label>
        		<input type="text" name="nip_pengelola_risiko" class="form-control">
        	</div>
        	<div class="form-group col-md-4">
        		<label>Kontak</label>
        		<input type="text" name="kontak1" class="form-control">
        	</div>
        	</div>
        	<div class="row">
        	<div class="form-group col-md-4">
        		<label>Pengendali Intern</label>
        		<input required="" type="text" name="nm_pengendali_intern" class="form-control">
        	</div>
        	<div class="form-group col-md-4">
        		<label>NIP Pengendali Intern</label>
        		<input type="text" name="nip_pengendali_intern" class="form-control">
        	</div>
        	<div class="form-group col-md-4">
        		<label>Kontak</label>
        		<input type="text" name="kontak2" class="form-control">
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
</div> -->


<!-- Modal Edit -->
<?php $no = 0; 
foreach ($penilaian_mandiri as $pm) : ?>
<div class="modal fade" id="EditData<?php echo $pm['id_pm']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Penilaian Mandiri</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">

      	<?php echo form_open_multipart('pm/update_data'); ?>
       
        	 
        	<input type="hidden" name="id_pm" value="<?php echo $pm['id_pm']; ?>">

        	<div class="row">
        	<div class="form-group col-md-6">
        		<label>Aspek yang Dinilai</label>
        		<textarea readonly type="text" rows="8" name="uraian_aspek" class="form-control"><?php echo $pm['uraian_aspek']; ?></textarea>
			</div>
			<div class="form-group col-md-6">
        		<label>Panduan Jawaban</label>
        		<textarea readonly type="text" rows="8" name="panduan" class="form-control"><?php echo $pm['panduan']; ?></textarea>
        	</div>
        	
        	</div>
        	<div class="row">	
            <div <?php 
              if ($pm['opsi5'] == "0"){echo "";} elseif ($pm['opsi3'] == "0.5"){echo "";} elseif ($pm['opsi1'] == "1"){echo "";} elseif ($pm['opsi4'] == "0.33"){echo "";} elseif ($pm['opsi2'] == "0.66"){echo "";} else {echo "hidden";}; ?>   class="form-group col-md-3">
            <label for="inputState">Jawaban</label>
            <select id="inputState" name="jawaban1" class="form-control" value="<?php 
              if ($pm['jawaban1'] == "0"){echo "Tidak";} elseif ($pm['jawaban1'] == "0.5"){echo "Sebagian";} elseif ($pm['jawaban1'] == "1"){echo "Ya";} elseif ($pm['jawaban1'] == "0.33"){echo "Sebagian Kecil";} elseif ($pm['jawaban1'] == "0.66"){echo "Sebagian Besar";} else {echo "";}; ?>">
            <option hidden="true" value="<?php echo $pm['jawaban1']; ?>"><?php 
              if ($pm['jawaban1'] == "0"){echo "Tidak";} elseif ($pm['jawaban1'] == "0.5"){echo "Sebagian";} elseif ($pm['jawaban1'] == "1"){echo "Ya";} elseif ($pm['jawaban1'] == "0.33"){echo "Sebagian Kecil";} elseif ($pm['jawaban1'] == "0.66"){echo "Sebagian Besar";} else {echo "";}; ?></option>
            <option <?php 
              if ($pm['opsi5'] == "0"){echo "";} else {echo "hidden";}; ?> value="0">Tidak</option>
            <option <?php 
              if ($pm['opsi4'] == "0.33"){echo "";} else {echo "hidden";}; ?> value="0.33">Sebagian Kecil</option>
            <option <?php 
              if ($pm['opsi3'] == "0.5"){echo "";} else {echo "hidden";}; ?> value="0.5">Sebagian</option>
            <option <?php 
              if ($pm['opsi2'] == "0.66"){echo "";} else {echo "hidden";}; ?> value="0.66">Sebagian Besar</option>
            <option <?php 
              if ($pm['opsi1'] == "1"){echo "";} else {echo "hidden";}; ?> value="1">Ya</option>
            </select>
          </div>  
          <div <?php 
              if ($pm['opsi5'] == "0"){echo "hidden";} elseif ($pm['opsi3'] == "0.5"){echo "hidden";} elseif ($pm['opsi1'] == "1"){echo "hidden";} elseif ($pm['opsi4'] == "0.33"){echo "hidden";} elseif ($pm['opsi2'] == "0.66"){echo "hidden";} else {echo "";}; ?> class="form-group col-md-3">
            <label>Jawaban</label>
            <input type="number" name="jawaban1" min="0" max="1" class="form-control" value="<?php echo $pm['jawaban1']; ?>">
          </div>
          <div class="form-group col-md-9">
            <label>Link Bukti</label>
            <input type="text" name="link_bukti" class="form-control" value="<?php echo $pm['link_bukti']; ?>">
          </div>
          </div>
          <div class="row"> 
        	<div class="form-group col-md-12">
        		<label>Penjelasan Jawaban</label>
        		<textarea type="text" rows="7" name="uraian_jawaban1" class="form-control"><?php echo $pm['uraian_jawaban1']; ?></textarea>
        	</div>
          
        	
        	
        	<!-- <div class="form-group col-md-4">
     		 <label for="inputState">Status Data</label>
      			<select id="inputState" name="status_data1" class="form-control" value="<?php 
					
						 if ($pm['status_data1'] == "0"){echo "Draft";} elseif ($pm['status_data1'] == "1"){echo "Aktif";} else {echo "Tidak Aktif";}; ?>">
        		
        		<option hidden="true" value="<?php echo $pm['status_data1']; ?>"><?php 
						  if ($pm['status_data1'] == "0"){echo "Draft";} elseif ($pm['status_data1'] == "1"){echo "Aktif";} else {echo "Tidak Aktif";}; ?></option>
        		<option value="0">Draft</option>
        		<option value="1">Aktif</option>
        		<option value="2">Tidak Aktif</option> 
      			</select>
   				 </div> -->
        	</div>

        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save</button>
        	
      <?php echo form_close(); ?>
      </div>

      
    </div>
  </div>
</div>
<?php endforeach; ?>


<!-- Modal Status Data -->
<?php 
foreach ($penilaian_mandiri as $pm) : ?>
<div class="modal fade" id="StatusData" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Ubah Status Data</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">

        <?php echo form_open_multipart('pm/update_status_data'); ?>
       
           
          
          
          <div class="row"> 
            
          
          
          
          
          <div class="form-group col-md-6">
         <label class="text-center" for="inputState">Status Data</label>
            <select id="inputState" name="status_data1" class="form-control" value="<?php 
          
             if ($pm['status_data1'] == "0"){echo "Draft";} elseif ($pm['status_data1'] == "1"){echo "Final";} else {echo "Tidak Aktif";}; ?>">
            
            <option hidden="true" value="<?php echo $pm['status_data1']; ?>"><?php 
              if ($pm['status_data1'] == "0"){echo "Draft";} elseif ($pm['status_data1'] == "1"){echo "Final";} else {echo "Tidak Aktif";}; ?></option>
            <option value="0">Draft</option>
            <option value="1">Final</option>
            </select>
           </div>
          </div>

        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" onclick="javascript: return confirm('Anda Yakin Merubah Status Penilaian Mandiri?')"  class="btn btn-primary">Save</button>
          
      <?php echo form_close(); ?>
      </div>

      
    </div>
  </div>
</div>
<?php endforeach; ?>

<!-- Modal Detail 
<?php $no = 0; 
foreach ($penilaian_mandiri as $pm) : ?>
<div class="modal fade" id="DetailData<?php echo $pm['id_profil']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
        		 <input type="text" readonly name="no_sk" class="form-control" value="<?php echo $pm['no_sk']; ?>">
			</div>
			<div class="form-group col-md-4">
        		<label>Tanggal SK</label>
        		<input type="date" readonly name="tgl_sk" class="form-control" value="<?php echo $pm['tgl_sk']; ?>">
        	</div>
        	<div class="form-group col-md-4">
        		<label>Nomor Telpon</label>
        		<input type="text" readonly name="no_telp" class="form-control" value="<?php echo $pm['no_telp']; ?>">
        	</div>
        	</div>
        	<div class="row">	
        	<div class="form-group col-md-4">
        		<label>Pemilik Risiko</label>
        		<input type="text" readonly name="nm_pemilik_risiko" class="form-control" value="<?php echo $pm['nm_pemilik_risiko']; ?>">
        	</div>
        	<div class="form-group col-md-4">
        		<label>NIP Pemilik Risiko</label>
        		<input type="text" readonly name="nip_pemilik_risiko" class="form-control" value="<?php echo $pm['nip_pemilik_risiko']; ?>">
        	</div>
        	<div class="form-group col-md-4">
        		<label>Selera Risiko</label>
        		<input type="text" readonly name="selera_risiko" class="form-control" value="<?php echo $pm['selera_risiko']; ?>">
 			</div>
        	</div>
        	<div class="row">
        	<div class="form-group col-md-4">
        		<label>Pengelola Risiko</label>
        		<input type="text" readonly name="nm_pengelola_risiko" class="form-control" value="<?php echo $pm['nm_pengelola_risiko']; ?>">
        	</div>
        	<div class="form-group col-md-4">
        		<label>NIP Pengelola Risiko</label>
        		<input type="text" readonly name="nip_pengelola_risiko" class="form-control" value="<?php echo $pm['nip_pengelola_risiko']; ?>">
        	</div>
        	<div class="form-group col-md-4">
        		<label>Kontak</label>
        		<input type="text" readonly name="kontak1" class="form-control" value="<?php echo $pm['kontak1']; ?>">
        	</div>
        	</div>
        	<div class="row">
        	<div class="form-group col-md-4">
        		<label>Pengendali Intern</label>
        		<input type="text" readonly name="nm_pengendali_intern" class="form-control" value="<?php echo $pm['nm_pengendali_intern']; ?>">
        	</div>
        	<div class="form-group col-md-4">
        		<label>NIP Pengendali Intern</label>
        		<input type="text" readonly name="nip_pengendali_intern" class="form-control" value="<?php echo $pm['nip_pengendali_intern']; ?>">
        	</div>
        	<div class="form-group col-md-4">
        		<label>Kontak</label>
        		<input type="text" readonly name="kontak2" class="form-control" value="<?php echo $pm['kontak2']; ?>">
        	</div>
        	
        	<div class="form-group col-md-4">
        		<label>Status Data</label>
        		<input type="text" readonly name="status_data1" class="form-control" value="<?php 
					
						  if ($pm['status_data1'] == "0"){echo "Draft";} elseif ($pm['status_data1'] == "1"){echo "Aktif";} else {echo "Tidak Aktif";}; ?>">
        	</div>
        	<div class="form-group col-md-8">
        		<label>Preview SK</label>
        		<a  role="button" href="../assets/upload_sk/<?php echo $pm['upload_sk']; ?>" name="upload_sk" class="form-control"><?php echo $pm['upload_sk']; ?></a>
        	
        	</div>
        	</div>

        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        
        	 
        </div>

      </div>

      
    </div>
  </div>
</div>
<?php endforeach; ?>
-->



</body>
</html>




