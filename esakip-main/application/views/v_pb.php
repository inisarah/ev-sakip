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
            <h1>Pemantauan Berkelanjutan</h1>
          </div>
          <div class="col-sm-7 col-5">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Pemantauan Berkelanjutan</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div  class="row">
          <div class="col-md-12">
           <div  class="card">
              <div class="card-header d-flex p-0">

                <ul class="nav nav-pills ml-1 p-3">
               <li class="nav-item">
                </li>
               </ul>
              <!--   <ul class="nav nav-pills ml-1 p-3">
               <li class="nav-item">
                 <?php
                     foreach ($pemantauan as $pb): ?>
                 <?php endforeach; ?>
                  <button type="button" class="btn btn-primary <?php 
          
              if ($pb['status_data3'] == "0"){echo "";} elseif ($pb['status_data3'] == "1"){echo "disabled";} else {echo "disabled";}; ?>"  <?php  if ($pb['status_data2'] == "0"){echo "hidden";} elseif ($pb['status_data2'] == "1"){echo "";} else {echo "";}; ?> data-toggle="modal" data-target="<?php 
          
              if ($pb['status_data3'] == "0"){echo "#TambahData";} elseif ($pb['status_data3'] == "1"){echo "";} else {echo "";}; ?>">
            Load Data
        </button>
        
               </li>
               </ul> -->

               <!-- <ul class="nav nav-pills ml-auto p-3">
               <li class="nav-item">
              
                
                    <?php
                     foreach ($pemantauan as $pb): ?>
                 <?php endforeach; ?>
                      <a  type="button" class="btn btn-primary <?php 
          
              if ($pb['status_data3'] == "0"){echo "";} elseif ($pb['status_data3'] == "1"){echo "disabled";} else {echo "disabled";}; ?>" <?php 
          
              if ($pb['status_data2'] == "0"){echo "hidden";} elseif ($pb['status_data2'] == "1"){echo "";} else {echo "";}; ?> data-toggle="modal" data-target="<?php 
          
              if ($pb['status_data3'] == "0"){echo "#StatusData";} elseif ($pb['status_data3'] == "1"){echo "";} else {echo "";}; ?>">Status Data Target: <?php 
          
              if ($pb['status_data3'] == "0"){echo "Draft";} elseif ($pb['status_data3'] == "1"){echo "Final";} else {echo "Tidak Aktif";}; ?>
                 </a>
                    
                    </li>
                    </ul> -->
                <!-- <ul class="nav nav-pills ml-auto p-3">
                                
                
                     <li class="nav-item">
               <?php
                     foreach ($pemantauan as $pb): ?>
                 <?php endforeach; ?>
                
                    
                      <a  type="button" class="btn btn-primary <?php 
          
              if ($pb['status_data4'] == "0"){echo "";} elseif ($pb['status_data4'] == "1"){echo "disabled";} else {echo "disabled";}; ?> <?php 
          
              if ($pb['status_data3'] == "0"){echo "disabled";} elseif ($pb['status_data3'] == "1"){echo "";} else {echo "";}; ?>" <?php 
          
              if ($pb['status_data2'] == "0"){echo "hidden";} elseif ($pb['status_data2'] == "1"){echo "";} else {echo "";}; ?> data-toggle="modal" data-target="<?php 
          
              if ($pb['status_data4'] == "0"){echo "#StatusData2";} elseif ($pb['status_data4'] == "1"){echo "";} else {echo "";}; ?>">Status Data Realisasi: <?php 
          
              if ($pb['status_data4'] == "0"){echo "Draft";} elseif ($pb['status_data4'] == "1"){echo "Final";} else {echo "Tidak Aktif";}; ?>
                 </a>
                    
                    </li>
                    </ul> -->
              </div>
              <!-- /.card-header -->

                

              <div class="card-body">

                <div class="dataTables_wrapper dt-bootstrap4">
                  <div class="row">
                    <div class="row col-md-12">
                <table class="table table-bordered table-hover">
                  <thead class="thead-dark">
                    <tr>
                      <th class="text-center align-middle" style="width: 10px">No</th>
                      <th class="text-center align-middle" style="word-wrap: break-word; width: 100px">Aspek yang Dinilai</th>
                      <th class="text-center align-middle"  style="word-wrap: width: 100px">Rencana Aksi</th>
                      <th class="text-center align-middle"  style="width: 50px" colspan="2">Target Triwulan</th>
                      <th class="text-center align-middle" colspan="2">Aksi</th>
                      <th class="text-center align-middle" style="width: 50px" colspan="2">Realisasi Triwulan</th>
                      <th class="text-center align-middle" style="word-wrap: break-word; width: 100px">Keterangan Realisasi</th>
                      <th class="text-center align-middle" style="word-wrap: break-word; width: 100px">Link Bukti</th>
                      <!-- <th class="text-center align-middle" style="width: 120px">Status Data</th> -->
                      <th class="text-center align-middle" colspan="2">Aksi</th>
                    </tr>
                  </thead>
                  <thead class="thead-dark">
                    <tr>
                      <th class="text-center align-middle" style="width: 10px" colspan="3"></th>
                      <th <?php if($this->session->userdata('periode') == "1"){echo "hidden";}else{echo "";}; ?> class="text-center align-middle" style="width: 10px; font-size:10px">TW1</th>
                      <th <?php if($this->session->userdata('periode') == "1"){echo "hidden";}else{echo "";}; ?> class="text-center align-middle" style="width: 10px; font-size:10px">TW2</th>
                      <th <?php if($this->session->userdata('periode') == "2"){echo "hidden";}else{echo "";}; ?> class="text-center align-middle" style="width: 10px; font-size:10px">TW3</th>
                      <th <?php if($this->session->userdata('periode') == "2"){echo "hidden";}else{echo "";}; ?> class="text-center align-middle" style="width: 10px; font-size:10px">TW4</th>
                      <th class="text-center align-middle" style="width: 10px; font-size:10px">Input</th>
                      <th class="text-center align-middle" style="width: 10px; font-size:10px">Status</th>
                      <th <?php if($this->session->userdata('periode') == "1"){echo "hidden";}else{echo "";}; ?> class="text-center align-middle" style="width: 10px; font-size:10px">TW1</th>
                      <th <?php if($this->session->userdata('periode') == "1"){echo "hidden";}else{echo "";}; ?> class="text-center align-middle" style="width: 10px; font-size:10px">TW2</th>
                      <th <?php if($this->session->userdata('periode') == "2"){echo "hidden";}else{echo "";}; ?> class="text-center align-middle" style="width: 10px; font-size:10px">TW3</th>
                      <th <?php if($this->session->userdata('periode') == "2"){echo "hidden";}else{echo "";}; ?> class="text-center align-middle" style="width: 10px; font-size:10px">TW4</th>
                      <th class="text-center align-middle" colspan="2"></th>
                      <th class="text-center align-middle" style="width: 10px; font-size:10px">Input</th>
                      <th class="text-center align-middle" style="width: 10px; font-size:10px">Status</th>
                    </tr>
                  </thead>
                  <tbody>

                    <?php
                     $no = 1;
                     foreach ($pemantauan as $pb): ?>

                    <tr <?php 
              if ($pb['rekomendasi'] == ""){echo "Hidden";} elseif ($pb['rekomendasi'] <> ""){echo "";} else {echo "";}; ?>>
                      <td class="text-center"><?php echo $no++ ?> </td>
                      <td class="text-justify" style="width: 350px" ><?php echo $pb['uraian_aspek']; ?> </td>
                      <td class="text-justify" style="width: 350px" ><?php echo $pb['uraian_renaksi']; ?> </td>
                      <td <?php if($this->session->userdata('periode') == "1"){echo "hidden";}else{echo "";}; ?> class="text-center align-middle" style="width: 10px" >  <i class="<?php 
                       if ($pb['target_tw1'] == "0"){echo "fas fa-check";} else {echo "";}; ?>"></td>
                      <td <?php if($this->session->userdata('periode') == "1"){echo "hidden";}else{echo "";}; ?> class="text-center align-middle" style="width: 10px" >  <i class="<?php 
                       if ($pb['target_tw2'] == "0"){echo "fas fa-check";} else {echo "";}; ?>"></td>
                      <td <?php if($this->session->userdata('periode') == "2"){echo "hidden";}else{echo "";}; ?> class="text-center align-middle" style="width: 10px" >
                        <i class="<?php 
                       if ($pb['target_tw3'] == "0"){echo "fas fa-check";} else {echo "";}; ?>">
                           </td>  
                      <td <?php if($this->session->userdata('periode') == "2"){echo "hidden";}else{echo "";}; ?> class="text-center align-middle" style="width: 10px" >  <i class="<?php 
                       if ($pb['target_tw4'] == "0"){echo "fas fa-check";} else {echo "";}; ?>"></td>


            <td class="text-center align-middle" style="width: 30px"><div <?php 
          
              if ($pb['status_data3'] == "0"){echo "";} elseif ($pb['status_data3'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
          
              if ($pb['status_data2'] == "0"){echo "Hidden";} elseif ($pb['status_data2'] == "1"){echo "";} else {echo "";}; ?> <?php 
          
              if ($pb['rekomendasi'] == ""){echo "Hidden";} elseif ($pb['rekomendasi'] <> ""){echo "";} else {echo "";}; ?> class= "btn btn-success btn-xs" data-toggle="modal" data-target="#EditData<?php echo $pb['id_pb']; ?>"><i class="fas fa-edit"></i></div></td>
              <td class="text-center align-middle" style="width: 30px"><?php 
          
              if ($pb['status_data3'] == "0" && $this->session->userdata('id_role') != 4 && $pb['uraian_renaksi'] != ""){echo "Draft";} elseif ($pb['status_data3'] == "1"){echo "Final";} else {echo "";}; ?><div <?php if($this->session->userdata('id_role') != 4){echo "hidden";} else {echo "";}; ?> <?php 
          
              if ($pb['status_data3'] == "0"){echo "";} elseif ($pb['status_data3'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
          
              if ($pb['status_data2'] == "0"){echo "Hidden";} elseif ($pb['status_data2'] == "1"){echo "";} else {echo "";}; ?> <?php 
          
              if ($pb['rekomendasi'] == ""){echo "Hidden";} elseif ($pb['rekomendasi'] <> ""){echo "";} else {echo "";}; ?> class= "btn btn-primary btn-xs"  title="Finalisasi Target" data-toggle="modal" data-target="#StatusData3<?php echo $pb['id_pb']; ?>"><i class="fas fa-check"></i></div></td>

             <!--  <td class="text-center align-middle" style="width: 30px" onclick="javascript: return confirm('Anda Yakin Hapus?')"><?php echo anchor('pb/hapus/'.$pb['id_pb'], '<div class="btn btn-danger btn-xs"><i class="fas fa-trash"></i></div>') ?></td>
 -->
                      <td <?php if($this->session->userdata('periode') == "1"){echo "hidden";}else{echo "";}; ?> class="text-center align-middle" style="width: 10px" >  <i class="<?php 
                       if ($pb['realisasi_tw1'] == "0"){echo "fas fa-check";} else {echo "";}; ?>"></td>
                      <td <?php if($this->session->userdata('periode') == "1"){echo "hidden";}else{echo "";}; ?> class="text-center align-middle" style="width: 10px" ><i class="<?php 
                       if ($pb['realisasi_tw2'] == "0"){echo "fas fa-check";} else {echo "";}; ?>"></td>
                      <td <?php if($this->session->userdata('periode') == "2"){echo "hidden";}else{echo "";}; ?> class="text-center align-middle" style="width: 10px" ><i class="<?php 
                       if ($pb['realisasi_tw3'] == "0"){echo "fas fa-check";} else {echo "";}; ?>"></td>  
                      <td <?php if($this->session->userdata('periode') == "2"){echo "hidden";}else{echo "";}; ?> class="text-center align-middle" style="width: 10px" ><i class="<?php 
                       if ($pb['realisasi_tw4'] == "0"){echo "fas fa-check";} else {echo "";}; ?>"></td>


              <td class="text-justify" style="width: 350px" ><?php echo $pb['ket_realisasi']; ?> </td>
              <td class="text-truncate align-middle" style="max-width: 150px;" style="width: 150px"><a href="<?php echo $pb['link_bukti']; ?>" target="_blank"><?php echo $pb['link_bukti']; ?></a></td>

            <!-- <td class="text-center" style="width: 50px"><?php 
          
              if ($pb['status_data2'] == "0"){echo "Draft";} elseif ($pb['status_data2'] == "1"){echo "Aktif";} else {echo "Tidak Aktif";}; ?>  </td> -->

                        <td class="text-center align-middle" style="width: 30px"><div <?php 
          
              if ($pb['status_data4'] == "0"){echo "";} elseif ($pb['status_data4'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
          
              if ($pb['status_data3'] == "0"){echo "Hidden";} elseif ($pb['status_data3'] == "1"){echo "";} else {echo "";}; ?> <?php 
          
              if ($pb['uraian_renaksi'] == ""){echo "Hidden";} elseif ($pb['uraian_renaksi'] <> ""){echo "";} else {echo "";}; ?> class= "btn btn-success btn-xs" data-toggle="modal" data-target="#Edit2<?php echo $pb['id_pb']; ?>"><i class="fas fa-edit"></i></div></td>

              <td class="text-center align-middle" style="width: 30px"><?php 
          
              if ($pb['status_data4'] == "0" && $pb['status_data3'] == "1" && $this->session->userdata('id_role') != 4 && $pb['ket_realisasi'] != ""){echo "Draft";} elseif ($pb['status_data4'] == "0" && $pb['status_data3'] == "0" && $this->session->userdata('id_role') != 4){echo "";} elseif ($pb['status_data4'] == "1"){echo "Final";} else {echo "";}; ?><div <?php if($this->session->userdata('id_role') != 4){echo "hidden";} else {echo "";}; ?> <?php 
          
              if ($pb['status_data4'] == "0"){echo "";} elseif ($pb['status_data4'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
          
              if ($pb['status_data3'] == "0"){echo "Hidden";} elseif ($pb['status_data3'] == "1"){echo "";} else {echo "";}; ?> <?php 
          
              if ($pb['uraian_renaksi'] == ""){echo "Hidden";} elseif ($pb['uraian_renaksi'] <> ""){echo "";} else {echo "";}; ?> class= "btn btn-primary btn-xs"  title="Finalisasi Realisasi" data-toggle="modal" data-target="#StatusData4<?php echo $pb['id_pb']; ?>"><i class="fas fa-check"></i></div></td>

                        <!--  <td class="text-center" style="width: 30px"><div class= "btn btn-secondary btn-xs" data-toggle="modal" data-target="#DetailData<?php echo $pb['id_profil']; ?>"><i class="fas fa-search"></i></div></td>
                        <td class="text-center" style="width: 30px" onclick="javascript: return confirm('Anda Yakin Hapus?')"><?php echo anchor('pm/hapus/'.$pb['id_profil'], '<div class="btn btn-danger btn-xs"><i class="fas fa-trash"></i></div>') ?></td> -->
                          
                    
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


  



<!-- Modal Tambah  -->

<div class="modal fade" id="TambahData" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Load Data</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
       
        <?php echo form_open_multipart('pb/tambah_data'); ?>

         

           
          <div class="row">
          
            <div class="form-group col-md-12">
         <label class="text-center align-middle" for="inputState">Load Data Aspek dari Evaluasi MR yang terdapat Rekomendasi untuk dibuatkan Rencana Aksi</label>


            <?php foreach ($combo_box as $cb) : ?>
            <select hidden id="inputState" name="id_evmr[]" class="form-control">
             
            <option value="<?php echo $cb['id_evmr']; ?>"> <?php echo $cb['id_evmr']; ?> </option>
              
            </select>
            <select hidden id="inputState" name="id_aspek[]" class="form-control">
             
            <option value="<?php echo $cb['id_aspek']; ?>"> <?php echo $cb['id_aspek']; ?> </option>
              
            </select>
            <select hidden id="inputState" name="tahun[]" class="form-control">
             
            <option value="<?php echo $cb['tahun']; ?>"> <?php echo $cb['tahun']; ?> </option>
              
            </select>
            <select hidden id="inputState" name="periode[]" class="form-control">
             
            <option value="<?php echo $cb['periode']; ?>"> <?php echo $cb['periode']; ?> </option>
              
            </select>
            <select hidden id="inputState" name="id_unit[]" class="form-control">
             
            <option value="<?php echo $cb['id_unit']; ?>"> <?php echo $cb['id_unit']; ?> </option>
              
            </select>
             <select hidden id="inputState" name="id_komponen[]" class="form-control">
             
            <option value="<?php echo $cb['id_komponen']; ?>"> <?php echo $cb['id_komponen']; ?> </option>
              
            </select>
            <select hidden id="inputState" name="id_subkomponen[]" class="form-control">
             
            <option value="<?php echo $cb['id_subkomponen']; ?>"> <?php echo $cb['id_subkomponen']; ?> </option>
              
            </select>
            <?php endforeach; ?>
          
           </div>
         
           
          </div>
          
           
      
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Load</button>
          
        <?php echo form_close(); ?>
      </div>

    </div>
  </div>
</div>


<!-- Modal Edit -->
<?php $no = 0; 
foreach ($pemantauan as $pb) : ?>
<div class="modal fade" id="EditData<?php echo $pb['id_pb']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Target Rencana Aksi</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">

        <?php echo form_open_multipart('pb/update_data'); ?>
       
           
          <input type="hidden" name="id_pb" value="<?php echo $pb['id_pb']; ?>">

          <div class="row">
          <div class="form-group col-md-6">
            <label>Aspek yang Dinilai</label>
            <textarea readonly type="text" rows="8" name="uraian_aspek" class="form-control text-justify"><?php echo $pb['uraian_aspek']; ?></textarea>
      </div>
      <div class="form-group col-md-6">
            <label>Rekomendasi</label>
            <textarea readonly type="text" rows="8" name="rekomendasi" class="form-control text-justify"><?php echo $pb['rekomendasi']; ?></textarea>
          </div>
          
          </div>
          <div class="row"> 
            <div class="form-group col-md-9">

            <label>Target Rencana Aksi</label>
               <div class="form-check">
                <div <?php if($this->session->userdata('periode') == "1"){echo "hidden";}else{echo "";}; ?> class="form-check form-check-inline">
           <input class="form-check-input" type="checkbox" name="target_tw1" value="<?php echo $pb['target_tw1']; ?>" <?php 
             if ($pb['target_tw1'] == "0"){echo "checked";} else {echo "";}; ?>>
             <label class="form-check-label" for="inlineCheckbox2">Triwulan 1</label>
              </div>
              <div <?php if($this->session->userdata('periode') == "1"){echo "hidden";}else{echo "";}; ?> class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="target_tw2" value="<?php echo $pb['target_tw2']; ?>" <?php 
             if ($pb['target_tw2'] == "0"){echo "checked";} else {echo "";}; ?>>
                <label class="form-check-label" for="inlineCheckbox2">Triwulan 2</label>
              </div>
              <div <?php if($this->session->userdata('periode') == "2"){echo "hidden";}else{echo "";}; ?> class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="target_tw3" value="<?php echo $pb['target_tw3']; ?>" <?php 
             if ($pb['target_tw3'] == "0"){echo "checked";} else {echo "";}; ?>>
                <label class="form-check-label" for="inlineCheckbox3">Triwulan 3</label>
              </div>
              <div <?php if($this->session->userdata('periode') == "2"){echo "hidden";}else{echo "";}; ?> class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="target_tw4" value="<?php echo $pb['target_tw4']; ?>" <?php 
             if ($pb['target_tw4'] == "0"){echo "checked";} else {echo "";}; ?>>
                <label class="form-check-label" for="inlineCheckbox4">Triwulan 4</label>
              </div>
              </div>
              
           </div>
          </div>

          <div class="row"> 
          <div class="form-group col-md-12">
            <label>Rencana Aksi</label>
            <textarea type="text" rows="7" name="uraian_renaksi" class="form-control text-justify"><?php echo $pb['uraian_renaksi']; ?></textarea>
          </div>

          
          </div>
          
          
          
          
          <!-- <div class="form-group col-md-4">
         <label for="inputState">Status Data</label>
            <select id="inputState" name="status_data2" class="form-control" value="<?php 
          
             if ($pb['status_data2'] == "0"){echo "Draft";} elseif ($pb['status_data2'] == "1"){echo "Aktif";} else {echo "Tidak Aktif";}; ?>">
            
            <option hidden="true" value="<?php echo $pb['status_data2']; ?>"><?php 
              if ($pb['status_data2'] == "0"){echo "Draft";} elseif ($pb['status_data2'] == "1"){echo "Aktif";} else {echo "Tidak Aktif";}; ?></option>
            <option value="0">Draft</option>
            <option value="1">Aktif</option>
            <option value="2">Tidak Aktif</option> 
            </select>
           </div> -->

        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save</button>
          
      <?php echo form_close(); ?>
      </div>

      
    </div>
  </div>
</div>
<?php endforeach; ?>



<!-- Modal Edit2 -->
<?php $no = 0; 
foreach ($pemantauan as $pb) : ?>
<div class="modal fade" id="Edit2<?php echo $pb['id_pb']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Realisasi Rencana Aksi</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">

        <?php echo form_open_multipart('pb/update_data2'); ?>
       
           
          <input type="hidden" name="id_pb" value="<?php echo $pb['id_pb']; ?>">

          <div class="row">
          <div class="form-group col-md-6">
            <label>Aspek yang Dinilai</label>
            <textarea readonly type="text" rows="8" name="uraian_aspek" class="form-control text-justify"><?php echo $pb['uraian_aspek']; ?></textarea>
      </div>
      <div class="form-group col-md-6">
            <label>Rekomendasi</label>
            <textarea readonly type="text" rows="8" name="rekomendasi" class="form-control text-justify"><?php echo $pb['rekomendasi']; ?></textarea>
          </div>
          
          </div>
          <div class="row"> 
            
            <div class="form-group col-md-9">

            <label>Target Rencana Aksi</label>
               <div class="form-check">
                <div <?php if($this->session->userdata('periode') == "1"){echo "hidden";}else{echo "";}; ?> class="form-check form-check-inline">
           <input disabled class="form-check-input" type="checkbox" name="target_tw1" value="<?php echo $pb['target_tw1']; ?>" <?php 
             if ($pb['target_tw1'] == "0"){echo "checked";} else {echo "";}; ?>>
             <label class="form-check-label" for="inlineCheckbox2">Triwulan 1</label>
              </div>
              <div <?php if($this->session->userdata('periode') == "1"){echo "hidden";}else{echo "";}; ?> class="form-check form-check-inline">
                <input disabled class="form-check-input" type="checkbox" name="target_tw2" value="<?php echo $pb['target_tw2']; ?>" <?php 
             if ($pb['target_tw2'] == "0"){echo "checked";} else {echo "";}; ?>>
                <label class="form-check-label" for="inlineCheckbox2">Triwulan 2</label>
              </div>
              <div <?php if($this->session->userdata('periode') == "2"){echo "hidden";}else{echo "";}; ?> class="form-check form-check-inline">
                <input disabled class="form-check-input" type="checkbox" name="target_tw3" value="<?php echo $pb['target_tw3']; ?>" <?php 
             if ($pb['target_tw3'] == "0"){echo "checked";} else {echo "";}; ?>>
                <label class="form-check-label" for="inlineCheckbox3">Triwulan 3</label>
              </div>
              <div <?php if($this->session->userdata('periode') == "2"){echo "hidden";}else{echo "";}; ?> class="form-check form-check-inline">
                <input disabled class="form-check-input" type="checkbox" name="target_tw4" value="<?php echo $pb['target_tw4']; ?>" <?php 
             if ($pb['target_tw4'] == "0"){echo "checked";} else {echo "";}; ?>>
                <label class="form-check-label" for="inlineCheckbox4">Triwulan 4</label>
              </div>
              </div>
           
           
          </div>

          
          </div>

          <div class="row"> 
            <div class="form-group col-md-9">

            <label>Realisasi Rencana Aksi</label>
               <div class="form-check">
                <div <?php if($this->session->userdata('periode') == "1"){echo "hidden";}else{echo "";}; ?> class="form-check form-check-inline">
           <input  class="form-check-input" type="checkbox" name="realisasi_tw1" value="<?php echo $pb['realisasi_tw1']; ?>" <?php 
             if ($pb['realisasi_tw1'] == "0"){echo "checked";} else {echo "";}; ?>>
             <label class="form-check-label" for="inlineCheckbox2">Triwulan 1</label>
              </div>
              <div <?php if($this->session->userdata('periode') == "1"){echo "hidden";}else{echo "";}; ?> class="form-check form-check-inline">
                <input  class="form-check-input" type="checkbox" name="realisasi_tw2" value="<?php echo $pb['realisasi_tw2']; ?>" <?php 
             if ($pb['realisasi_tw2'] == "0"){echo "checked";} else {echo "";}; ?> >
                <label class="form-check-label" for="inlineCheckbox2">Triwulan 2</label>
              </div>
              <div <?php if($this->session->userdata('periode') == "2"){echo "hidden";}else{echo "";}; ?> class="form-check form-check-inline">
                <input  class="form-check-input" type="checkbox" name="realisasi_tw3" value="<?php echo $pb['realisasi_tw3']; ?>" <?php 
             if ($pb['realisasi_tw3'] == "0"){echo "checked";} else {echo "";}; ?> >
                <label class="form-check-label" for="inlineCheckbox3">Triwulan 3</label>
              </div>
              <div <?php if($this->session->userdata('periode') == "2"){echo "hidden";}else{echo "";}; ?> class="form-check form-check-inline">
                <input  class="form-check-input" type="checkbox" name="realisasi_tw4" value="<?php echo $pb['realisasi_tw4']; ?>" <?php 
             if ($pb['realisasi_tw4'] == "0"){echo "checked";} else {echo "";}; ?>>
                <label class="form-check-label" for="inlineCheckbox4">Triwulan 4</label>
              </div>
              </div>
           
           
          </div>

          
          </div>

          <div class="row"> 
          <div class="form-group col-md-12">
            <label>Link Bukti</label>
            <input type="text" name="link_bukti" class="form-control" value="<?php echo $pb['link_bukti']; ?>">
          </div>
          </div>
          <div class="row">
          <div class="form-group col-md-6">
            <label>Rencana Aksi</label>
            <textarea readonly type="text" rows="7" name="uraian_renaksi" class="form-control text-justify"><?php echo $pb['uraian_renaksi']; ?></textarea>
          </div> 
          <div class="form-group col-md-6">
            <label>Keterangan Realisasi</label>
            <textarea type="text" rows="7" name="ket_realisasi" class="form-control text-justify"><?php echo $pb['ket_realisasi']; ?></textarea>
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


<!-- Modal Status Data3 -->
<?php 
foreach ($pemantauan as $pb) : ?>
<div class="modal fade" id="StatusData3<?php echo $pb['id_pb']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Ubah Status Data</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">

        <?php echo form_open_multipart('pb/update_status_data'); ?>
       
           
          <input type="hidden" name="id_pb" value="<?php echo $pb['id_pb']; ?>">
          
          <div class="row">
            
          
          
          
          
          <div class="form-group">
         <label class="text-center align-middle" for="inputState">Anda Yakin Merubah Status Target Rencana Aksi ini?</label>
            <select hidden id="inputState" name="status_data3" class="form-control" value="1">
            
            <option hidden="true" value="1">Final</option>
            <option hidden value="1">Final</option>
            </select>
           </div>
          </div>

        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tidak</button>
        <button type="submit"  class="btn btn-primary">Ya</button>
          
      <?php echo form_close(); ?>
      </div>

      
    </div>
  </div>
</div>
<?php endforeach; ?>

<!-- Modal Status Data4 -->
<?php 
foreach ($pemantauan as $pb) : ?>
<div class="modal fade" id="StatusData4<?php echo $pb['id_pb']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Ubah Status Data</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">

        <?php echo form_open_multipart('pb/update_status_data2'); ?>
       
           
          <input type="hidden" name="id_pb" value="<?php echo $pb['id_pb']; ?>">
          
          <div class="row">
            
          
          
          
          
          <div class="form-group">
         <label class="text-center align-middle" for="inputState">Anda Yakin Merubah Status Realisasi Rencana Aksi ini?</label>
            <select hidden id="inputState" name="status_data4" class="form-control" value="1">
            
            <option hidden="true" value="1">Final</option>
            <option hidden value="1">Final</option>
            </select>
           </div>
          </div>

        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tidak</button>
        <button type="submit"  class="btn btn-primary">Ya</button>
          
      <?php echo form_close(); ?>
      </div>

      
    </div>
  </div>
</div>
<?php endforeach; ?>


<!-- Modal Status Data -->
<?php 
foreach ($pemantauan as $pb) : ?>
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

        <?php echo form_open_multipart('pb/update_status_data'); ?>
       
           
          
          
          <div class="row">
            
          
          
          
          
          <div class="form-group col-md-6">
         <label class="text-center" for="inputState">Status Data</label>
            <select id="inputState" name="status_data3" class="form-control" value="<?php 
          
             if ($pb['status_data3'] == "0"){echo "Draft";} elseif ($pb['status_data3'] == "1"){echo "Final";} else {echo "Tidak Aktif";}; ?>">
            
            <option hidden="true" value="<?php echo $pb['status_data3']; ?>"><?php 
              if ($pb['status_data3'] == "0"){echo "Draft";} elseif ($pb['status_data3'] == "1"){echo "Final";} else {echo "Tidak Aktif";}; ?></option>
            <option value="0">Draft</option>
            <option value="1">Final</option>
            </select>
           </div>
          </div>

        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" onclick="javascript: return confirm('Anda Yakin Merubah Status Target Renaksi?')"  class="btn btn-primary">Save</button>
          
      <?php echo form_close(); ?>
      </div>

      
    </div>
  </div>
</div>
<?php endforeach; ?>


<!-- Modal Status Data2 -->
<?php 
foreach ($pemantauan as $pb) : ?>
<div class="modal fade" id="StatusData2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Ubah Status Data</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">

        <?php echo form_open_multipart('pb/update_status_data2'); ?>
       
           
          
          
          <div class="row">
            
          
          
          
          
          <div class="form-group col-md-6">
         <label class="text-center" for="inputState">Status Data</label>
            <select id="inputState" name="status_data4" class="form-control" value="<?php 
          
             if ($pb['status_data4'] == "0"){echo "Draft";} elseif ($pb['status_data4'] == "1"){echo "Final";} else {echo "Tidak Aktif";}; ?>">
            
            <option hidden="true" value="<?php echo $pb['status_data4']; ?>"><?php 
              if ($pb['status_data4'] == "0"){echo "Draft";} elseif ($pb['status_data4'] == "1"){echo "Final";} else {echo "Tidak Aktif";}; ?></option>
            <option value="0">Draft</option>
            <option value="1">Final</option>
            </select>
           </div>
          </div>

        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" onclick="javascript: return confirm('Anda Yakin Merubah Status Realisasi Renaksi?')"  class="btn btn-primary">Save</button>
          
      <?php echo form_close(); ?>
      </div>

      
    </div>
  </div>
</div>
<?php endforeach; ?>



<!-- Modal Detail 
<?php $no = 0; 
foreach ($pemantauan as $pb) : ?>
<div class="modal fade" id="DetailData<?php echo $pb['id_profil']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
             <input type="text" readonly name="no_sk" class="form-control" value="<?php echo $pb['no_sk']; ?>">
      </div>
      <div class="form-group col-md-4">
            <label>Tanggal SK</label>
            <input type="date" readonly name="tgl_sk" class="form-control" value="<?php echo $pb['tgl_sk']; ?>">
          </div>
          <div class="form-group col-md-4">
            <label>Nomor Telpon</label>
            <input type="text" readonly name="no_telp" class="form-control" value="<?php echo $pb['no_telp']; ?>">
          </div>
          </div>
          <div class="row"> 
          <div class="form-group col-md-4">
            <label>Pemilik Risiko</label>
            <input type="text" readonly name="nm_pemilik_risiko" class="form-control" value="<?php echo $pb['nm_pemilik_risiko']; ?>">
          </div>
          <div class="form-group col-md-4">
            <label>NIP Pemilik Risiko</label>
            <input type="text" readonly name="nip_pemilik_risiko" class="form-control" value="<?php echo $pb['nip_pemilik_risiko']; ?>">
          </div>
          <div class="form-group col-md-4">
            <label>Selera Risiko</label>
            <input type="text" readonly name="selera_risiko" class="form-control" value="<?php echo $pb['selera_risiko']; ?>">
      </div>
          </div>
          <div class="row">
          <div class="form-group col-md-4">
            <label>Pengelola Risiko</label>
            <input type="text" readonly name="nm_pengelola_risiko" class="form-control" value="<?php echo $pb['nm_pengelola_risiko']; ?>">
          </div>
          <div class="form-group col-md-4">
            <label>NIP Pengelola Risiko</label>
            <input type="text" readonly name="nip_pengelola_risiko" class="form-control" value="<?php echo $pb['nip_pengelola_risiko']; ?>">
          </div>
          <div class="form-group col-md-4">
            <label>Kontak</label>
            <input type="text" readonly name="kontak1" class="form-control" value="<?php echo $pb['kontak1']; ?>">
          </div>
          </div>
          <div class="row">
          <div class="form-group col-md-4">
            <label>Pengendali Intern</label>
            <input type="text" readonly name="nm_pengendali_intern" class="form-control" value="<?php echo $pb['nm_pengendali_intern']; ?>">
          </div>
          <div class="form-group col-md-4">
            <label>NIP Pengendali Intern</label>
            <input type="text" readonly name="nip_pengendali_intern" class="form-control" value="<?php echo $pb['nip_pengendali_intern']; ?>">
          </div>
          <div class="form-group col-md-4">
            <label>Kontak</label>
            <input type="text" readonly name="kontak2" class="form-control" value="<?php echo $pb['kontak2']; ?>">
          </div>
          
          <div class="form-group col-md-4">
            <label>Status Data</label>
            <input type="text" readonly name="status_data2" class="form-control" value="<?php 
          
              if ($pb['status_data2'] == "0"){echo "Draft";} elseif ($pb['status_data2'] == "1"){echo "Aktif";} else {echo "Tidak Aktif";}; ?>">
          </div>
          <div class="form-group col-md-8">
            <label>Preview SK</label>
            <a  role="button" href="../assets/upload_sk/<?php echo $pb['upload_sk']; ?>" name="upload_sk" class="form-control"><?php echo $pb['upload_sk']; ?></a>
          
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




