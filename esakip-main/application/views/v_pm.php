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
                
               
                   <div <?php if($this->session->userdata('id_unit') == ""){echo "hidden";}else{echo "";}; ?> class="col-">

                    <?php if (($this->session->userdata('id_role') == 4 || $this->session->userdata('id_role') == 1) && !empty($loadtu)): ?>
                    <?php foreach ($loadtu as $load): ?>
                        <button type="button" class="btn btn-primary" <?php if ($load['id_pm'] == "") { echo ""; } elseif ($load['id_pm'] != "") { echo "disabled"; } else { echo "disabled"; }; ?>
                            data-toggle="modal" data-target="<?php if ($load['id_pm'] == "") { echo "#InsertData"; } elseif ($load['id_pm'] != "") { echo "#"; } else { echo "#"; }; ?>">
                            Load Data PM
                        </button>
                    <?php endforeach; ?>
                <?php endif; ?>
                 
             
                   <?php foreach ($loadtu as $load): ?>
                    <?php if ($load['id_pm'] != ""): ?>
                    <a class="btn btn-success" href="<?php echo base_url('pm/excel') ?>">Excel</a>
                    <?php endif; ?>
                   <?php endforeach; ?>
                   

                </div>   
              </div>
              <!-- /.card-header -->

                <div class="card-body table-responsive">

                <div class="dataTables_wrapper dt-bootstrap4">
                  <div class="row">
                    <div class="row col-md-12" >
               
                  <tbody >
                    
                    

                      
                    <tr>
                      
                      <td >



                      



              <div class="card-body p-0">
                
                <table class="table table-hover">
                  <thead class="thead-dark">
                    <tr>
                      <th class="text-center align-middle" style="width: 50px" >Kode</th>
                      <th class="text-center align-middle" style="width: 950px">Komponen</th>
                      <th class="text-center align-middle" style="width: 50px" >Bobot</th>
                      <th class="text-center align-middle" style="width: 100px" colspan="2" >Nilai Akuntabilitas Kinerja</th>
                      
                      
                  </thead>
                  <tbody>
                    

                    <?php foreach ($komp as $kom): ?>

                     <tr data-widget="expandable-table" elementId="k<?php echo $kom['id_komponen']; ?>" aria-expanded="false">
                      <td class="text-center align-middle"><?php echo $kom['kd_komponen']; ?></td>
                      <td>
                        <i class="expandable-table-caret fas fa-caret-right fa-fw"></i>
                        <?php echo $kom['uraian_komponen']; ?>
                      </td>
                      <td class="text-center align-middle" style="width: 50px"><?php echo $kom['bobot']; ?></td>
                      <td class="text-center align-middle" style="width: 50px"><?php $format = number_format((float)$kom['nilaik'],2,",","."); echo $format; ?></td>
                      <td class="text-center align-middle" style="width: 50px"><?php $format = number_format((float)$kom['nilaikpersen'],2,",","."); echo $format; ?>%</td>
                     
                    </tr>

                  

                    <tr class="expandable-body">
                      <td colspan="5">
                        <div class="p-0" style="display: none;">
                          <table class="table table-hover table-bordered">
                            <thead class="table-secondary">
                    <tr>
                      <th class="text-center align-middle" style="width: 50px" >Kode</th>
                      <th class="text-center align-middle" style="width: 950px">Subkomponen</th>
                      <th class="text-center align-middle" style="width: 50px" >Bobot</th>
                      <th class="text-center align-middle" style="width: 50px" colspan="2" >Keberadaan, Kualitas dan Pemanfaatan</th>
                      <th class="text-center align-middle" style="width: 50px" >Jawaban Antara</th>
                      <th class="text-center align-middle" style="width: 50px" >Nilai Akhir</th>
                      <th class="text-center align-middle" style="width: 50px" colspan="2" >Nilai Akuntabilitas Kinerja</th>
                      <!-- <th class="text-center align-middle" style="display:none;visibility:hidden;width: 20px" colspan="2" >Bukti (Link/File)</th>
                      <th class="text-center align-middle" style="display:none;visibility:hidden;width: 20px" >Aksi</th> -->
                      <th class="text-center align-middle" style="width: 20px" colspan="2" >Bukti (Link/File)</th>
                      <th class="text-center align-middle" style="width: 20px" >Aksi</th>
                      
                      
                      </tr>
                  </thead>
                            
                  <tbody>
                    
                    <?php foreach ($sub as $subk): ?>
                       <?php if ($subk['id_komponen'] === $kom['id_komponen']): ?>
                     <tr data-widget="expandable-table" elementId="s<?php echo $subk['id_subkomponen']; ?>" aria-expanded="false">
                      <td class="text-center align-middle"><?php echo $subk['kd_subkomponen']; ?></td>
                      <td class="text-justify">
                        <i class="expandable-table-caret fas fa-caret-right fa-fw"></i>
                        <?php echo $subk['uraian_subkomponen']; ?>
                      </td>
                      <td class="text-center align-middle"><?php echo $subk['bobot2']; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['skorpersen'],2,",","."); echo $format; ?>%</td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['skor'],2,",","."); echo $format; ?></td>
                      <td title="<?php echo $subk['dok_pendukung']; ?>" class="text-center align-middle"><?php echo $subk['jawabanantara']; ?></td>
                      <td title="<?php echo $subk['uraian_jawaban0']; ?>" class="text-center align-middle"><?php echo $subk['jawabanantara']; ?></td>
                      <!-- <td class="text-center align-middle"><?php $format = number_format($subk['nilai'],2,",","."); echo $format; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['nilaipersen'],2,",","."); echo $format; ?>%</td> -->
                      <td class="text-center align-middle"><?php $format = number_format((float)$subk['nilai'],2,",","."); echo $format; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['nilaipersen'],2,",","."); echo $format; ?>%</td>
                      <td title="Terisi jika Jawaban Akhir A atau AA" class="text-truncate align-middle" style="max-width: 150px;" style="width: 150px">
                                  <i class="expandable-table-caret "></i>
                                  <div class="text-truncate">
                                        <a href="<?php echo $subk['link_bukti0']; ?>" target="_blank"><?php echo $subk['link_bukti0']; ?></a>
                                      </div>
                                      <div class="text-truncate">
                                        <a href="<?php echo $subk['link_bukti03']; ?>" target="_blank"><?php echo $subk['link_bukti03']; ?></a>
                                      </div>
                                </td>
                                <td class="text-center align-middle" style="width: 30px">
                                <?php if ($subk['status_data'] == "0" && ($this->session->userdata('id_role') == 1 || $this->session->userdata('id_role') == 4)): ?>
                                    <!-- <div class="btn btn-primary btn-xs open-modal02" data-toggle="modal" data-id_pm0="<?php echo $subk['id_pm0']; ?>">
                                        <i class="fas fa-upload"></i>
                                    </div> -->
                                <?php endif; ?>
                                <?php if ($subk['link_bukti02'] != ""): ?>
                                <a class="btn btn-secondary btn-xs" href="../assets/bukti_pm/<?php echo $subk['link_bukti02']; ?>" target="_blank">
                                    <i class="fas fa-search"></i>
                                </a>
                                <?php endif; ?>
                            </td>

                      <td class="text-center align-middle" style="width: 30px">
                          <?php if (($this->session->userdata('id_role') == 1 || $this->session->userdata('id_role') == 4) && $subk['status_data'] == "0"): ?>
                              <div class="btn btn-info btn-xs open-modal0" data-id_pm0="<?php echo $subk['id_pm0']; ?>">
                                  <i class="fas fa-edit"></i>
                              </div>
                          <?php endif; ?>
                      </td>
                     

                    </tr>

                      

                    <tr class="expandable-body">
                      <td colspan="12">
                        <div class="p-0" style="display: none;">
                          <table class="table table-hover table-bordered">
                            <thead class="table-secondary">


                              

                    <tr>
                      <th class="text-center align-middle" style="width: 20px" >Kode</th>
                      <th class="text-center align-middle" style="width: 300px">Kriteria yang dinilai</th>
                      <th class="text-center align-middle" style="width: 50px" >Bobot</th>
                      <th class="text-center align-middle" style="width: 50px" >Jawaban</th>
                      <th class="text-center align-middle" style="width: 300px">Penjelasan Jawaban</th>
                      <th class="text-center align-middle" style="width: 50px" colspan="2">Bukti (Link/File)</th>
                      <th class="text-center align-middle" style="width: 20px" >Aksi</th>
                      
                      
                  </thead>
                            <tbody>

                              <?php foreach ($kri as $krit): ?>
                              <?php if ($krit['id_subkomponen'] === $subk['id_subkomponen']): ?>
                              <tr data-widget="expandable-table" aria-expanded="false">
                                <td class="text-center" ><?php echo $krit['kd_aspek']; ?></td>
                                <td class="text-justify" style="width: 400px">
                                  <i class="expandable-table-caret"></i>
                                 <?php echo $krit['uraian_aspek']; ?>
                                </td> 
                                <td class="text-center" ><?php echo $krit['bobot']; ?></td>
                                <td title="<?php echo $krit['catatan']; ?>" <?php  echo $krit['pilihan_jawaban'];?> class="text-center align-middle">
                                <?php 
                                if($krit['pilihan_jawaban'] == "1"){
                                  if ($krit['jawaban1'] == "") {echo "Jawaban Kosong";} 
                                  elseif (($krit['jawaban1']/$krit['bobot']) == "0"){echo "Tidak";} 
                                  elseif (($krit['jawaban1']/$krit['bobot']) == "1"){echo "Ya";} 
                                }
                                elseif($krit['pilihan_jawaban'] == "2"){
                                  if ($krit['jawaban1'] == "") {echo "Jawaban Kosong";}
                                  elseif (($krit['jawaban1']/$krit['bobot']) == "0"){echo "C";} 
                                  elseif (($krit['jawaban1']/$krit['bobot']) == "0.5"){echo "B";} 
                                  elseif (($krit['jawaban1']/$krit['bobot']) == "1"){echo "A";}  
                                  elseif ($krit['jawaban1'] == "") {echo "Jawaban Kosong";}; 
                                }
                                elseif($krit['pilihan_jawaban'] == "3"){
                                  if ($krit['jawaban1'] == "") {echo "Jawaban Kosong";}
                                  elseif (($krit['jawaban1']/$krit['bobot']) == "0"){echo "D";} 
                                  elseif (($krit['jawaban1']/$krit['bobot']) == "1"){echo "A";} 
                                  elseif (($krit['jawaban1']/$krit['bobot']) == "0.33"){echo "C";} 
                                  elseif (($krit['jawaban1']/$krit['bobot']) == "0.67"){echo "B";} 
                                }
                                elseif($krit['pilihan_jawaban'] == "4"){
                                  if ($krit['jawaban1'] == "") {echo "Jawaban Kosong";}
                                  elseif (($krit['jawaban1']/$krit['bobot']) == "0"){echo "E";} 
                                  elseif (($krit['jawaban1']/$krit['bobot']) == "0.5"){echo "C";} 
                                  elseif (($krit['jawaban1']/$krit['bobot']) == "1"){echo "A";} 
                                  elseif (($krit['jawaban1']/$krit['bobot']) == "0.33"){echo "Sebagian Kecil";} 
                                  elseif (($krit['jawaban1']/$krit['bobot']) == "0.66"){echo "Sebagian Besar";} 
                                  elseif (($krit['jawaban1']/$krit['bobot']) == "0.25"){echo "D";} 
                                  elseif (($krit['jawaban1']/$krit['bobot']) == "0.75"){echo "B";} 
                                  elseif ($krit['jawaban1'] == "") {echo "Jawaban Kosong";}; 
                                }else {echo "Jawaban Kosong";}; 
                                 ?> 
                                </td>
                                <td class="text-justify" style="width: 600px">
                                  <i class="expandable-table-caret"></i>
                                 <?php echo $krit['uraian_jawaban1']; ?>
                                </td>
                              <td title="<?php echo $krit['dok_pendukung2']; ?>" class="text-truncate align-middle" style="max-width: 150px; width: 150px;">
                                      <i class="expandable-table-caret"></i>
                                      <div class="text-truncate">
                                        <a href="<?php echo $krit['link_bukti']; ?>" target="_blank"><?php echo $krit['link_bukti']; ?></a>
                                      </div>
                                      <div class="text-truncate">
                                        <a href="<?php echo $krit['link_bukti3']; ?>" target="_blank"><?php echo $krit['link_bukti3']; ?></a>
                                      </div>
                                    </td>

                                <td class="text-center align-middle" style="width: 30px">
                                      <?php if ($krit['status_data'] == "0" && ($this->session->userdata('id_role') == 1 || $this->session->userdata('id_role') == 4)): ?>
                                          <div class="btn btn-primary btn-xs open-modal2" data-toggle="modal" data-id_pm="<?php echo $krit['id_pm']; ?>">
                                              <i class="fas fa-upload"></i>
                                          </div>
                                      <?php endif; ?>
                                      <?php if ($krit['link_bukti2'] != ""): ?>
                                      <a class="btn btn-secondary btn-xs" href="../assets/bukti_pm/<?php echo $krit['link_bukti2']; ?>" target="_blank">
                                          <i class="fas fa-search"></i>
                                      </a>
                                      <?php endif; ?>
                                  </td>


                              <td class="text-center align-middle" style="width: 30px">
                                <?php if ($krit['status_data'] == "0" && ($this->session->userdata('id_role') == 1 || $this->session->userdata('id_role') == 4)): ?>
                                    <div class="btn btn-success btn-xs open-modal" data-id_pm="<?php echo $krit['id_pm']; ?>">
                                        <i class="fas fa-edit"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                              
                              </tr>
                               <?php endif; ?>
                            <?php endforeach; ?>

                     
                           
                            </tbody>
                          </table>
                        </div>
                      </td>
                    </tr>

                    <?php endif; ?>
                               <?php endforeach; ?>
                     </tbody>
                          </table>
                        </div>
                      </td>
                    </tr>
                      


                           <?php endforeach; ?>
                                             

                    <?php foreach ($sumkom as $sumk): ?>
                    <tr class="table-secondary" data-widget="expandable-table" aria-expanded="false">
                      <td colspan="2">
                        <i class="expandable-table-caret "></i>
                        NILAI AKUNTABILITAS KINERJA
                      </td>
                      <td class="text-center align-middle"><?php echo $sumk['sumbobot']; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format((float)$sumk['sumnilaik'],2,",","."); echo $format; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format((float)$sumk['sumnilaikpersen'],2,",","."); echo $format; ?>%</td>
                    </tr>
                    <?php endforeach; ?>
              <?php foreach ($sumkom as $sumk): ?>
                   <tr class="table" data-widget="expandable-table" aria-expanded="false">
                      <td colspan="3">
                        <i class="expandable-table-caret "></i>
                        PREDIKAT
                      </td>
                      
                      <td <?php if($this->session->userdata('id_unit') == ""){echo "hidden";}else{echo "";}; ?> class="text-center align-middle"><?php $format = floatval(str_replace(',', '.', $sumk['sumnilaik'])); if ($format == 0){echo "E";} elseif ($format > 0.01 && $format <= 30.00){echo "D";} elseif ($format > 30.01 && $format <= 50.00){echo "C";} elseif ($format >= 50.01 && $format <= 60.00){echo "CC";} elseif ($format >= 60.01 && $format <= 70.00){echo "B";}elseif ($format >= 70.01 && $format <= 80.00){echo "BB";} elseif ($format >= 80.01 && $format <= 90.00){echo "A";} elseif ($format >= 90.01 && $format <= 100){echo "AA";} else {echo "";}; ?></td>
                        <td <?php if($this->session->userdata('id_unit') != ""){echo "hidden";}else{echo "";}; ?> class="text-center align-middle"></td>
                        <td class="text-center align-middle"></td>
                      
                    </tr>
                    <?php endforeach; ?>
                  
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </td> 
                        
                      
                          
                    
                   </tr>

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


<!-- Modal Insert -->
<div class="modal fade" id="InsertData" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Load Data PM</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        
        <?php echo form_open_multipart('pm/insert_pm'); ?>
           

            
            
          
          </div>

        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        
        <button  type="submit" class="btn btn-primary">Load</button>
         
        <?php echo form_close(); ?>
      </div>

      
    </div>
  </div>
  </div>



<!-- Modal Edit -->
<div class="modal fade" id="EditData" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Penilaian Kriteria</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
         <form id="formkrit">

        <input type="hidden" id="id_pm" name="id_pm">
        <input type="hidden" id="pilihan_jawaban" name="pilihan_jawaban">
        <input type="hidden" id="bobot" name="bobot">

          <div class="row">
            <div class="form-group col-md-6">
              <label>Kriteria yang Dinilai</label>
              <textarea readonly type="text" rows="8" name="catatan" id="catatan" class="form-control text-justify"></textarea>
            </div>
            <div class="form-group col-md-6">
              <label>Daftar Evidance</label>
              <textarea readonly type="text" rows="8" name="dok_pendukung2" id="dok_pendukung2" class="form-control text-justify"></textarea>
            </div>
          </div>
          <div class="row">
            <div id=pilihan1 style="visibility= hidden" class="form-group col-md-2">
              <label>Jawaban</label>
              <select name="jawaban1" id="jawaban1" class="form-control">
                <option hidden value="">Y/T</option>
                <option value="1">Ya</option>
                <option value="0">Tidak</option>
              </div>
              </select>
            </div>
            <!-- kriteria jawaban 2 -->
            <div id=pilihan2 style="visibility= hidden" class="form-group col-md-2">
              <label>Jawaban</label>
              <select name="jawaban2" id="jawaban2" class="form-control">
                <option hidden value="">A/B/C</option>
                <option value="1">A</option>
                <option value="0.5">B</option>
                <option value="0">C</option>
              </div>
              </select>
            </div>
            <!-- kriteria jawaban 3 -->
            <div id=pilihan3 style="visibility= hidden" class="form-group col-md-2">
              <label>Jawaban</label>
              <select name="jawaban3" id="jawaban3" class="form-control">
                <option hidden value="">A/B/C/D</option>
                <option value="1">A</option>
                <option value="0.67">B</option>
                <option value="0.33">C</option>
                <option value="0">D</option>
              </div>
              </select>
            </div>
            <!-- kriteria jawaban 4 -->
            <div id=pilihan4 style="visibility= hidden" class="form-group col-md-2">
              <label>Jawaban</label>
              <select name="jawaban4" id="jawaban4" class="form-control">
                <option hidden value="">A/B/C/D/E</option>
                <option value="1">A</option>
                <option value="0.75">B</option>
                <option value="0.5">C</option>
                <option value="0.25">D</option>
                <option value="0">E</option>
              </div>
              </select>
            </div>

            <div class="form-group col-md-5">
              <label>Bukti Dokumen (Link)</label>
              <input type="text" name="link_bukti" id="link_bukti" class="form-control">
            </div>
            <div class="form-group col-md-5">
              <label>Bukti Dokumen Tambahan (Link)</label>
              <input type="text" name="link_bukti3" id="link_bukti3" class="form-control">
            </div>
          </div>
          <div class="row">
            <div class="form-group col-md-12">
              <label>Penjelasan Jawaban</label>
              <textarea type="text" rows="7" name="uraian_jawaban1" id="uraian_jawaban1" class="form-control text-justify"></textarea>
            </div>
          </div>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button id="submitkrit" class="btn btn-primary">Save</button>
        </form>
      </div>
    </div>
  </div>
</div>


<script>
   $(document).ready(function () {
    $("#submitkrit").click(function (event) {
      event.preventDefault();
        // Jika validasi kedua tidak memunculkan pesan kesalahan
        if ($('#formkrit').valid()) {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url('pm/update_data'); ?>",
                data: $("#formkrit").serialize(),
                success: function (response) {
                    toastr.success('Data berhasil disimpan!', 'Sukses');
                    location.reload();
                },
                error: function () {
                    alert("Terjadi kesalahan saat menyimpan data.");
                }
            });
        }
    });
});
</script>



<!-- Modal Edit Sub -->
<div class="modal fade" id="EditDataSub" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Penilaian Akhir Setelah Penambahan</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">

        
        <form id="formsub">
           
          <input type="hidden" name="id_pm0" id="id_pm0">
          <input type="hidden" name="jawaban0" id="jawaban0">

          <div class="row">
          <div class="form-group col-md-6">
            <label>Subkomponen yang Dinilai</label>
            <textarea readonly type="text" rows="8" name="uraian_subkomponen" id="uraian_subkomponen" class="form-control text-justify"></textarea>
      </div>
      <!-- <div class="form-group col-md-6">
            <label>Dokumen yang Harus Disediakan</label>
            <textarea readonly type="text" rows="8" name="dok_pendukung" id="dok_pendukung" class="form-control text-justify"></textarea>
          </div> -->
          
          </div>
          <div class="row"> 
            

            <div class="form-group col-md-2">
            <label>Jawaban Antara</label>
            <input readonly type="text" name="jawabanantara" id="jawabanantara" class="form-control">
          </div>  

          <!-- <div class="form-group col-md-2">
            <label>Jawaban Akhir</label>
            <select id="jawaban0" name="jawaban0" class="form-control">
              <option value="" hidden="true">Pilih Jawaban</option>
              <option value="100">AA</option>
              <option value="90">A</option>
              <option value="80">BB</option>
              <option value="70">B</option>
              <option value="60">CC</option>
              <option value="50">C</option>
              <option value="30">D</option>
              <option value="0">E</option>
            </select>
          </div>   -->


          <!-- <div class="form-group col-md-4">
            <label>Bukti Dokumen (Link)</label>
            <input title="Wajib jika Jawaban Akhir A / AA" type="text" id="link_bukti0" name="link_bukti0" class="form-control" placeholder="Wajib jika Jawaban Akhir A / AA">
          </div>
          <div class="form-group col-md-4">
            <label>Bukti Dokumen Tambahan (Link)</label>
            <input title="Bukti Tambahan" type="text" id="link_bukti03" name="link_bukti03" class="form-control" placeholder="Bukti Tambahan">
          </div> -->


          
          </div>
          <div class="row"> 
          <!-- <div class="form-group col-md-12">
            <label>Penjelasan Jawaban</label>
            <textarea id="uraian_jawaban0" title="Wajib diisi jika Jawaban Akhir A atau AA" type="text" rows="7" name="uraian_jawaban0" class="form-control text-justify" placeholder="Wajib diisi jika Jawaban Akhir A atau AA"></textarea>
          </div> -->
          
          
          
          </div>

        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button id="submitsub" class="btn btn-primary">Save</button>
          
     </form>
      </div>

      
    </div>
  </div>
</div>



<script>
   $(document).ready(function () {
    $("#submitsub").click(function (event) {
      event.preventDefault();
        // Jika validasi kedua tidak memunculkan pesan kesalahan
        if ($('#formsub').valid()) {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url('pm/update_data2'); ?>",
                data: $("#formsub").serialize(),
                success: function (response) {
                    toastr.success('Data berhasil disimpan!', 'Sukses');
                    location.reload();
                },
                error: function () {
                    alert("Terjadi kesalahan saat menyimpan data.");
                }
            });
        }
    });
});
</script>



<!-- Modal Upload Bukti -->
<div class="modal fade" id="UploadData" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Upload Bukti Kriteria</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">

        <?php echo form_open_multipart('pm/upload_bukti'); ?>
       
           
          <input type="hidden" name="id_pm" id="id_pm2">

          <div class="form-group col-md-12">
            <label>File Bukti</label>
            <input type="file" name="link_bukti2" id="link_bukti2" class="form-control">
          </div>
          <div class="row">
          
           </div>
           
          

        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save</button>
          
      <?php echo form_close(); ?>
      </div>

      
    </div>
  </div>
</div>



<!-- Modal Upload Bukti Sub -->
<div class="modal fade" id="UploadDataSub" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Upload Bukti Subkomponen</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">

        <?php echo form_open_multipart('pm/upload_bukti0'); ?>
       
           
          <input type="hidden" name="id_pm0" id="id_pm02">

          <div class="form-group col-md-12">
            <label>File Bukti</label>
            <input type="file" name="link_bukti02" id="link_bukti02" class="form-control">
          </div>
          <div class="row">
          
           </div>
           
          

        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save</button>
          
      <?php echo form_close(); ?>
      </div>

      
    </div>
  </div>
</div>



<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
  // Simpan status tree view saat diubah
function saveTreeViewState(elementId, expanded) {
    localStorage.setItem("treeview_" + elementId, expanded);
}

// Baca status tree view saat halaman dimuat
function loadTreeViewState(elementId) {
    var expanded = localStorage.getItem("treeview_" + elementId);
    if (expanded === "true") {
        return true;
    }
    return false;
}

// Tandai tree view yang harus diubah saat halaman dimuat
document.addEventListener("DOMContentLoaded", function () {
    var expandableElements = document.querySelectorAll("[data-widget='expandable-table']");
    expandableElements.forEach(function (element) {
        var elementId = element.getAttribute("elementId");
        var expanded = loadTreeViewState(elementId);

        // Atur aria-expanded berdasarkan status yang disimpan
        element.setAttribute("aria-expanded", expanded);

        // Tambahkan event listener untuk menyimpan status saat diubah
        element.addEventListener("click", function () {
            var expanded = element.getAttribute("aria-expanded") === "true";
            saveTreeViewState(elementId, !expanded);
        });
    });
});

</script>

<script>
$(document).ready(function() {
  // Fungsi untuk mengambil dan menampilkan data pada modal
  function showData(id_pm) {
    // Mengirim permintaan AJAX ke Datakriteria/getData dengan parameter id_pm
    $.ajax({
      url: '<?php echo base_url("Datakriteria/getData"); ?>',
      type: 'GET',
      data: { id_pm: id_pm }, // Menggunakan parameter id_pm
      dataType: 'json',
      success: function(response) {
        // Mengisikan data ke dalam elemen-elemen pada modal
        $('#id_pm').val(response.id_pm);
        $('#uraian_aspek').val(response.uraian_aspek);
        $('#catatan').val(response.catatan);
        $('#dok_pendukung2').val(response.dok_pendukung2);
        $('#bobot').val(response.bobot);
        $('#pilihan_jawaban').val(response.pilihan_jawaban);
        $('#jawaban1').val(response.jawaban1/response.bobot);
        $('#jawaban2').val(response.jawaban1/response.bobot);
        $('#jawaban3').val(response.jawaban1/response.bobot);
        $('#jawaban4').val(response.jawaban1/response.bobot);
        $('#link_bukti').val(response.link_bukti);
        $('#link_bukti3').val(response.link_bukti3);
        $('#uraian_jawaban1').val(response.uraian_jawaban1);
        // Tampilkan modal
        $('#EditData').modal('show');
        if(response.pilihan_jawaban == 1){
          document.getElementById('pilihan1').style.visibility="visible"
          document.getElementById('pilihan2').style.visibility="hidden"
          document.getElementById('pilihan3').style.visibility="hidden"
          document.getElementById('pilihan4').style.visibility="hidden"

          document.getElementById('pilihan1').style.display="block"
          document.getElementById('pilihan2').style.display="none"
          document.getElementById('pilihan3').style.display="none"
          document.getElementById('pilihan4').style.display="none"
        }
        if(response.pilihan_jawaban == 2){
          document.getElementById('pilihan2').style.visibility="visible"
          document.getElementById('pilihan1').style.visibility="hidden"
          document.getElementById('pilihan3').style.visibility="hidden"
          document.getElementById('pilihan4').style.visibility="hidden"
          
          document.getElementById('pilihan1').style.display="none"
          document.getElementById('pilihan2').style.display="block"
          document.getElementById('pilihan3').style.display="none"
          document.getElementById('pilihan4').style.display="none"
        }
        if(response.pilihan_jawaban == 3){
          document.getElementById('pilihan1').style.display="none"
          document.getElementById('pilihan2').style.display="none"
          document.getElementById('pilihan3').style.display="block"
          document.getElementById('pilihan4').style.display="none"
          
          document.getElementById('pilihan3').style.visibility="visible"
          document.getElementById('pilihan2').style.visibility="hidden"
          document.getElementById('pilihan1').style.visibility="hidden"
          document.getElementById('pilihan4').style.visibility="hidden"

          
        }
        if(response.pilihan_jawaban == 4){
          document.getElementById('pilihan4').style.visibility="visible"
          document.getElementById('pilihan2').style.visibility="hidden"
          document.getElementById('pilihan3').style.visibility="hidden"
          document.getElementById('pilihan1').style.visibility="hidden"

          document.getElementById('pilihan1').style.display="none"
          document.getElementById('pilihan2').style.display="none"
          document.getElementById('pilihan3').style.display="none"
          document.getElementById('pilihan4').style.display="block"
        }
      },
      error: function() {
        alert('Terjadi kesalahan saat mengambil data.');
      }
    });
  }

  // Event click pada link dengan class "open-modal"
  $('.open-modal').click(function(e) {
    e.preventDefault();
    // Mengambil id dari atribut data-id
    var id_pm = $(this).data('id_pm'); // Menggunakan data-id_pm sebagai sumber id_pm
    // Memanggil fungsi showData dengan parameter id_pm
    showData(id_pm);
  });
});
</script>


<script>
$(document).ready(function() {
  // Fungsi untuk mengambil dan menampilkan data pada modal
  function showDataSub(id_pm0) {
    // Mengirim permintaan AJAX ke Datakriteria/getData dengan parameter id_pm
    $.ajax({
      url: '<?php echo base_url("Datasub/getData"); ?>',
      type: 'GET',
      data: { id_pm0: id_pm0 }, // Menggunakan parameter id_pm
      dataType: 'json',
      success: function(response) {
        // Mengisikan data ke dalam elemen-elemen pada modal
        $('#id_pm0').val(response.id_pm0);
        $('#uraian_subkomponen').val(response.uraian_subkomponen);
        $('#dok_pendukung').val(response.dok_pendukung);
        $('#jawabanantara').val(response.jawabanantara);
        $('#jawaban0').val(parseFloat(response.skor).toFixed(2));
        $('#link_bukti0').val(response.link_bukti0);
        $('#link_bukti03').val(response.link_bukti03);
        $('#uraian_jawaban0').val(response.uraian_jawaban0);
        // Tampilkan modal
        $('#EditDataSub').modal('show');
      },
      error: function() {
        alert('Terjadi kesalahan saat mengambil data.');
      }
    });
  }

  // Event click pada link dengan class "open-modal"
  $('.open-modal0').click(function(e) {
    e.preventDefault();
    // Mengambil id dari atribut data-id
    var id_pm0 = $(this).data('id_pm0'); // Menggunakan data-id_pm sebagai sumber id_pm
    // Memanggil fungsi showData dengan parameter id_pm
    showDataSub(id_pm0);
  });
});
</script>



<script>
$(document).ready(function() {
  // Fungsi untuk mengambil dan menampilkan data pada modal
  function showData2(id_pm) {
    // Mengirim permintaan AJAX ke Datakriteria/getData dengan parameter id_pm
    $.ajax({
      url: '<?php echo base_url("Datakriteria/getData"); ?>',
      type: 'GET',
      data: { id_pm: id_pm }, // Menggunakan parameter id_pm
      dataType: 'json',
      success: function(response) {
        // Mengisikan data ke dalam elemen-elemen pada modal
        $('#id_pm2').val(response.id_pm);
        // Tampilkan modal
        $('#UploadData').modal('show');
      },
      error: function() {
        alert('Terjadi kesalahan saat mengambil data.');
      }
    });
  }

  // Event click pada link dengan class "open-modal"
  $('.open-modal2').click(function(e) {
    e.preventDefault();
    // Mengambil id dari atribut data-id
    var id_pm = $(this).data('id_pm'); // Menggunakan data-id_pm sebagai sumber id_pm
    // Memanggil fungsi showData dengan parameter id_pm
    showData2(id_pm);
  });
});
</script>


<script>
$(document).ready(function() {
  // Fungsi untuk mengambil dan menampilkan data pada modal
  function showDataSub2(id_pm0) {
    // Mengirim permintaan AJAX ke Datakriteria/getData dengan parameter id_pm
    $.ajax({
      url: '<?php echo base_url("Datasub/getData"); ?>',
      type: 'GET',
      data: { id_pm0: id_pm0 }, // Menggunakan parameter id_pm
      dataType: 'json',
      success: function(response) {
        // Mengisikan data ke dalam elemen-elemen pada modal
        $('#id_pm02').val(response.id_pm0);
        // Tampilkan modal
        $('#UploadDataSub').modal('show');
      },
      error: function() {
        alert('Terjadi kesalahan saat mengambil data.');
      }
    });
  }

  // Event click pada link dengan class "open-modal"
  $('.open-modal02').click(function(e) {
    e.preventDefault();
    // Mengambil id dari atribut data-id
    var id_pm0 = $(this).data('id_pm0'); // Menggunakan data-id_pm sebagai sumber id_pm
    // Memanggil fungsi showData dengan parameter id_pm
    showDataSub2(id_pm0);
  });
});
</script>


<script>
$(document).ready(function() {

  $.validator.addMethod("noLeadingZero", function(value, element) {
    return /^(?!0\d+)/.test(value);
  }, "Angka tidak boleh memiliki 0 di depannya.");

  $('#formkrit').validate({
    rules: {
      jawaban1: {
        required: true,
        digits: true,
        range: [0, 1],
        noLeadingZero: true
      },
      link_bukti: {
        required: {
          depends: function() {
            if(parseInt($('#pilihan_jawaban').val()) === 1){
              return parseFloat($('#jawaban1').val(), 10) !== 0;
            }
            else if(parseInt($('#pilihan_jawaban').val()) === 2){
              return parseFloat($('#jawaban2').val(), 10) !== 0;
            }
            else if(parseInt($('#pilihan_jawaban').val()) === 3){
              return parseFloat($('#jawaban3').val(), 10) !== 0;
            }
            else if(parseInt($('#pilihan_jawaban').val()) === 4){
              return parseFloat($('#jawaban4').val(), 10) !== 0;
            }
          }
        }
      },
      uraian_jawaban1: {
        required: {
          depends: function() {
            if(parseInt($('#pilihan_jawaban').val()) === 1){
              return parseFloat($('#jawaban1').val(), 10) !== 0;
            }
            else if(parseInt($('#pilihan_jawaban').val()) === 2){
              return parseFloat($('#jawaban2').val(), 10) !== 0;
            }
            else if(parseInt($('#pilihan_jawaban').val()) === 3){
              return parseFloat($('#jawaban3').val(), 10) !== 0;
            }
            else if(parseInt($('#pilihan_jawaban').val()) === 4){
              return parseFloat($('#jawaban4').val(), 10) !== 0;
            }
          }
        }
      }
    },
    messages: {
      jawaban1: {
        required: "Jawaban harus diisi!",
        digits: "Jawaban hanya boleh sesuai pilihan!",
        range: "Jawaban hanya boleh sesuai pilihan!",
        noLeadingZero: "Angka tidak boleh memiliki 0 di depannya."
      },
      link_bukti: {
        required: "Bukti dokumen harus diisi!"
      },
      uraian_jawaban1: {
        required: "Penjelasan Jawaban harus diisi!"
      }
    },
    errorElement: 'span',
    errorClass: 'invalid-feedback',
    errorPlacement: function(error, element) {
      error.insertAfter(element);
    },
    highlight: function(element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function(element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    },
    submitHandler: function(form) {
      console.log('valid');
      form.submit();
    }
  });
});

</script>

<script>
$(document).ready(function() {
  // Menambahkan metode validasi khusus untuk jawaban0
  $.validator.addMethod("allowedValue", function(value, element, param) {
    return param.includes(parseInt(value, 10));
  }, "Jawaban hanya boleh 0, 30, 50, 60, 70, 80, 90, atau 100.");

  $.validator.addMethod("noLeadingZero", function(value, element) {
    return /^(?!0\d+)/.test(value);
  }, "Angka tidak boleh memiliki 0 di depannya.");

  $('#formsub').validate({
    rules: {
      // jawaban0: {
      //   required: true,
      //   digits: true,
      //   allowedValue: [0, 30, 50, 60, 70, 80, 90, 100],
      //   noLeadingZero: true
      // },
      // link_bukti0: {
      //   required: function(element) {
      //     return parseInt($('#jawaban0').val(), 10) > 81;
      //   }
      // },
      // uraian_jawaban0: {
      //   required: function(element) {
      //     return parseInt($('#jawaban0').val(), 10) > 81;
      //   }
      // }
    },
    messages: {
      jawaban0: {
        required: "Jawaban Akhir harus diisi!",
        digits: "Jawaban hanya boleh sesuai pilihan!",
        allowedValue: "Jawaban hanya boleh sesuai pilihan!",
        noLeadingZero: "Jawaban hanya boleh sesuai pilihan!"
      },
      link_bukti0: {
        required: "Bukti dokumen harus diisi jika Jawaban Akhir A atau AA!"
      },
      uraian_jawaban0: {
        required: "Penjelasan Jawaban harus diisi jika Jawaban Akhir A atau AA!"
      }
    },
    errorElement: 'span',
    errorClass: 'invalid-feedback',
    errorPlacement: function(error, element) {
      error.insertAfter(element);
    },
    highlight: function(element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function(element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    },
    submitHandler: function(form) {
      console.log('valid');
      form.submit();
    }
  });
});
</script>


<script>
  // Menangani perubahan pada jawaban antara
  $(document).ready(function() {
    $('#EditDataSub').on('shown.bs.modal', function() {
  $('#jawabanantara').on('change', function() {
  var jawabanantara = $(this).val();
  // var jawaban0Dropdown = $('#jawaban0');

  // Menghapus semua opsi jawaban akhir
  jawaban0Dropdown.empty();

  // Menambahkan opsi jawaban akhir yang sesuai berdasarkan jawaban antara
  if (jawabanantara === 'AA') {
    jawaban0Dropdown.append($('<option>', { value: '100', text: 'AA' }));
  }
  if (jawabanantara === 'A') {
    jawaban0Dropdown.append($('<option>', { value: '90', text: 'A' }));
  }
  if (jawabanantara === 'BB') {
    jawaban0Dropdown.append($('<option>', { value: '80', text: 'BB' }));
  } else if (jawabanantara === 'B') {
    jawaban0Dropdown.append($('<option>', { value: '70', text: 'B' }));
  } else if (jawabanantara === 'CC') {
    jawaban0Dropdown.append($('<option>', { value: '60', text: 'CC' }));
  } else if (jawabanantara === 'C') {
    jawaban0Dropdown.append($('<option>', { value: '50', text: 'C' }));
    } else if (jawabanantara === 'D') {
    jawaban0Dropdown.append($('<option>', { value: '30', text: 'D' }));
  } else if (jawabanantara === 'E') {
    jawaban0Dropdown.append($('<option>', { value: '0', text: 'E' }));
  }

  // Menetapkan nilai jawaban akhir pertama sebagai nilai default
  jawaban0Dropdown.val(jawaban0Dropdown.find('option:first').val());
});
     // Memanggil perubahan acara saat halaman dimuat
    $('#jawabanantara').trigger('change');
  });
  });
</script>



</body>
</html>




