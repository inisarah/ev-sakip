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
            <h1>Evaluasi Inspektorat</h1>
          </div>
          <div class="col-sm-7 col-5">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Evaluasi Inspektorat</li>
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
             
                    <!-- <a class="btn btn-success" <?php if($this->session->userdata('id_unit') == ""){echo "hidden";}else{echo "";}; ?> href="<?php echo base_url('ev/excel') ?>">Excel</a> -->
                   
                   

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
                      <th class="text-center align-middle" style="width: 50px" colspan="2" >Nilai Akuntabilitas Kinerja</th>
                      
                      
                  </thead>
                  <tbody>
                    

                    <?php foreach ($kom1 as $kom): ?>

                     <tr data-widget="expandable-table" aria-expanded="true">
                      <td class="text-center align-middle"><?php echo $kom['kd_komponen']; ?></td>
                      <td>
                        <i class="expandable-table-caret fas fa-caret-right fa-fw"></i>
                        <?php echo $kom['uraian_komponen']; ?>
                      </td>
                      <td class="text-center align-middle"><?php echo $kom['bobot']; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format((float)$kom['nilaik'],2,",","."); echo $format; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format((float)$kom['nilaikpersen'],2,",","."); echo $format; ?>%</td>
                     
                    </tr>

                  <?php endforeach; ?>

                    <tr class="expandable-body">
                      <td colspan="5">
                        <div class="p-0" style="display: none;">
                          <table class="table table-hover table-bordered">
                            <thead class="table-secondary">
                    <tr>
                      <th class="text-center align-middle" style="width: 50px" >Kode</th>
                      <th class="text-center align-middle" style="width: 950px">Subkomponen</th>
                      <th class="text-center align-middle" style="width: 50px" >Nilai Akhir PM</th>
                      <th class="text-center align-middle" style="width: 20px" >Link Bukti PM</th>
                      <th class="text-center align-middle" style="width: 50px" >Bobot</th>
                      <th class="text-center align-middle" style="width: 50px" colspan="2" >Keberadaan, Kualitas dan Pemanfaatan</th>
                      <th class="text-center align-middle" style="width: 50px" >Jwbn Antara</th>
                      <th class="text-center align-middle" style="width: 50px" >Nilai Akhir</th>
                      <th class="text-center align-middle" style="width: 50px" colspan="2" >Nilai Akuntabilitas Kinerja</th>
                      <th class="text-center align-middle" style="width: 20px" >Perbaikan</th>
                      <th class="text-center align-middle" style="width: 20px" >Aksi</th>
                      
                      
                      </tr>
                  </thead>
                            
                  <tbody>
                    
                    <?php foreach ($sub1ai as $subk): ?>

                     <tr data-widget="expandable-table" aria-expanded="false">
                      <td class="text-center align-middle"><?php echo $subk['kd_subkomponen']; ?></td>
                      <td class="text-justify">
                        <i class="expandable-table-caret fas fa-caret-right fa-fw"></i>
                        <?php echo $subk['uraian_subkomponen']; ?>
                      </td>
                      <td title="<?php echo $subk['uraian_jawaban0']; ?>" class="text-center align-middle"><?php 
                      if ($subk['jawaban0'] == "100"){echo "AA";} elseif ($subk['jawaban0'] == "90"){echo "A";} elseif ($subk['jawaban0'] == "80"){echo "BB";} elseif ($subk['jawaban0'] == "70"){echo "B";} elseif ($subk['jawaban0'] == "60"){echo "CC";} elseif ($subk['jawaban0'] == "50"){echo "C";} elseif ($subk['jawaban0'] == "30"){echo "D";} elseif ($subk['jawaban0'] == "0"){echo "E";} else {echo "";}; ?></td>
                      <td title="Terisi jika Jawaban Akhir A atau AA" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $subk['link_bukti0']; ?>" target="_blank"><?php echo $subk['link_bukti0']; ?></a>
                                </td>

                      <td class="text-center align-middle"><?php echo $subk['bobot2']; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['skorpersen'],2,",","."); echo $format; ?>%</td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['skor'],2,",","."); echo $format; ?></td>
                      <td title="<?php echo $subk['dok_pendukung']; ?>" class="text-center align-middle"><?php echo $subk['jawabanantara']; ?></td>
                      <td title="<?php echo $subk['catatan_ev0']; ?>" class="text-center align-middle"><?php 
                      if ($subk['jawaban0ev'] == "100"){echo "AA";} elseif ($subk['jawaban0ev'] == "90"){echo "A";} elseif ($subk['jawaban0ev'] == "80"){echo "BB";} elseif ($subk['jawaban0ev'] == "70"){echo "B";} elseif ($subk['jawaban0ev'] == "60"){echo "CC";} elseif ($subk['jawaban0ev'] == "50"){echo "C";} elseif ($subk['jawaban0ev'] == "30"){echo "D";} elseif ($subk['jawaban0ev'] == "0"){echo "E";} else {echo "";}; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format((float)$subk['nilai'],2,",","."); echo $format; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['nilaipersen'],2,",","."); echo $format; ?>%</td>
                      <td title="Terisi jika Jawaban Akhir A atau AA" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $subk['link_bukti0ev']; ?>" target="_blank"><?php echo $subk['link_bukti0ev']; ?></a>
                                </td>
                      <td class="text-center align-middle" style="width: 30px">
                                 <div <?php 
                              if ($subk['status_data'] == "1"){echo "";} elseif ($subk['status_data'] == "0"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($subk['status_data1'] == "0"){echo "";} elseif ($subk['status_data1'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($subk['perbaikan0'] == "1" && $this->session->userdata('id_role') == "1"){echo "";} elseif ($subk['perbaikan0'] == "0" && $this->session->userdata('id_role') == "1"){echo "Hidden";} else {echo "Hidden";}; ?> class= "btn btn-primary btn-xs" data-toggle="modal" data-target="#EditDataSub<?php echo $subk['id_ev0']; ?>"><i class="fas fa-edit"></i></div></td>
                     

                    </tr>

                      <?php endforeach; ?>

                    <tr class="expandable-body">
                      <td colspan="13">
                        <div class="p-0" style="display: none;">
                          <table class="table table-hover table-bordered">
                            <thead class="table-secondary">


                              

                    <tr>
                      <th class="text-center align-middle" style="width: 20px" >Kode</th>
                      <th class="text-center align-middle" style="width: 200px">Kriteria yang dinilai</th>
                      <th class="text-center align-middle" style="width: 50px" >Jawaban PM</th>
                      <th class="text-center align-middle" style="width: 100px" colspan="2">Link Bukti PM</th>
                      <th class="text-center align-middle" style="width: 50px" >Jawaban</th>
                      <th class="text-center align-middle" style="width: 200px">Catatan Evaluasi</th>
                      <th class="text-center align-middle" style="width: 100px" >Perbaikan</th>
                      <th class="text-center align-middle" style="width: 20px" >Aksi</th>
                      
                      
                  </thead>
                            <tbody>

                       
                              <?php foreach ($sub1a as $krit): ?>
                              
                              <tr data-widget="expandable-table " aria-expanded="false">
                                <td class="text-center" ><?php echo $krit['kd_aspek']; ?></td>
                                <td class="text-justify" style="width: 350px">
                                  <i class="expandable-table-caret"></i>
                                 <?php echo $krit['uraian_aspek']; ?>
                                </td>
                                <td title="<?php echo $krit['uraian_jawaban1']; ?>" <?php 
                                 if ($krit['opsi5'] == "0"){echo "";} elseif ($krit['opsi3'] == "0.5"){echo "";} elseif ($krit['opsi1'] == "1"){echo "";} elseif ($krit['opsi4'] == "0.33"){echo "";} elseif ($krit['opsi2'] == "0.66"){echo "";} else {echo "hidden";}; ?> class="text-center align-middle"><?php 
                                if ($krit['jawaban1'] == "0"){echo "Tidak";} elseif ($krit['jawaban1'] == "0.5"){echo "Sebagian";} elseif ($krit['jawaban1'] == "1"){echo "Ya";} elseif ($krit['jawaban1'] == "0.33"){echo "Sebagian Kecil";} elseif ($krit['jawaban1'] == "0.66"){echo "Sebagian Besar";} else {echo "Y/T";}; ?> </td>
                                <td title="<?php echo $krit['dok_pendukung2']; ?>" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_bukti']; ?>" target="_blank"><?php echo $krit['link_bukti']; ?></a>
                                </td>
                                <td title="<?php echo $krit['catatan']; ?>" class="text-truncate align-middle" style="max-width: 75px;" style="width: 75px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_bukti2']; ?>" target="_blank"><?php echo $krit['link_bukti2']; ?></a>
                                </td> 
                                <td title="<?php echo $krit['catatan']; ?>" <?php 
                                 if ($krit['opsi5'] == "0"){echo "";} elseif ($krit['opsi3'] == "0.5"){echo "";} elseif ($krit['opsi1'] == "1"){echo "";} elseif ($krit['opsi4'] == "0.33"){echo "";} elseif ($krit['opsi2'] == "0.66"){echo "";} else {echo "hidden";}; ?> class="text-center align-middle"><?php 
                                if ($krit['jawaban2'] == "0"){echo "Tidak";} elseif ($krit['jawaban2'] == "0.5"){echo "Sebagian";} elseif ($krit['jawaban2'] == "1"){echo "Ya";} elseif ($krit['jawaban2'] == "0.33"){echo "Sebagian Kecil";} elseif ($krit['jawaban2'] == "0.66"){echo "Sebagian Besar";} else {echo "Y/T";}; ?> </td>
                                <td class="text-justify" style="width: 350px">
                                  <i class="expandable-table-caret"></i>
                                 <?php echo $krit['catatan_ev']; ?>
                                </td>
                              <td title="<?php echo $krit['dok_pendukung2']; ?>" class="text-truncate align-middle" style="max-width: 50px;" style="width: 50px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_buktiev']; ?>" target="_blank"><?php echo $krit['link_buktiev']; ?></a>
                                </td>
                               <td  class="text-center align-middle" style="width: 30px">
                                 <div <?php 
                              if ($krit['status_data'] == "1"){echo "";} elseif ($krit['status_data'] == "0"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($krit['status_data1'] == "0"){echo "";} elseif ($krit['status_data1'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($krit['perbaikan'] == "1" && $this->session->userdata('id_role') == "1"){echo "";} elseif ($krit['perbaikan'] == "0" && $this->session->userdata('id_role') == "1"){echo "Hidden";} else {echo "Hidden";}; ?> class= "btn btn-success btn-xs" data-toggle="modal" data-target="#EditData<?php echo $krit['id_ev']; ?>"><i class="fas fa-edit"></i></div></td>
                              
                              </tr>
                              
                            
                               <?php endforeach; ?>
                     
                           
                            </tbody>
                          </table>
                        </div>
                      </td>
                    </tr>



                       <?php foreach ($sub1bi as $subk): ?>

                     <tr data-widget="expandable-table" aria-expanded="false">
                      <td class="text-center align-middle"><?php echo $subk['kd_subkomponen']; ?></td>
                      <td class="text-justify">
                        <i class="expandable-table-caret fas fa-caret-right fa-fw"></i>
                        <?php echo $subk['uraian_subkomponen']; ?>
                      </td>
                      <td title="<?php echo $subk['uraian_jawaban0']; ?>" class="text-center align-middle"><?php 
                      if ($subk['jawaban0'] == "100"){echo "AA";} elseif ($subk['jawaban0'] == "90"){echo "A";} elseif ($subk['jawaban0'] == "80"){echo "BB";} elseif ($subk['jawaban0'] == "70"){echo "B";} elseif ($subk['jawaban0'] == "60"){echo "CC";} elseif ($subk['jawaban0'] == "50"){echo "C";} elseif ($subk['jawaban0'] == "30"){echo "D";} elseif ($subk['jawaban0'] == "0"){echo "E";} else {echo "";}; ?></td>
                      <td title="Terisi jika Jawaban Akhir A atau AA" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $subk['link_bukti0']; ?>" target="_blank"><?php echo $subk['link_bukti0']; ?></a>
                                </td>

                      <td class="text-center align-middle"><?php echo $subk['bobot2']; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['skorpersen'],2,",","."); echo $format; ?>%</td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['skor'],2,",","."); echo $format; ?></td>
                      <td title="<?php echo $subk['dok_pendukung']; ?>" class="text-center align-middle"><?php echo $subk['jawabanantara']; ?></td>
                      <td title="<?php echo $subk['catatan_ev0']; ?>" class="text-center align-middle"><?php 
                      if ($subk['jawaban0ev'] == "100"){echo "AA";} elseif ($subk['jawaban0ev'] == "90"){echo "A";} elseif ($subk['jawaban0ev'] == "80"){echo "BB";} elseif ($subk['jawaban0ev'] == "70"){echo "B";} elseif ($subk['jawaban0ev'] == "60"){echo "CC";} elseif ($subk['jawaban0ev'] == "50"){echo "C";} elseif ($subk['jawaban0ev'] == "30"){echo "D";} elseif ($subk['jawaban0ev'] == "0"){echo "E";} else {echo "";}; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format((float)$subk['nilai'],2,",","."); echo $format; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['nilaipersen'],2,",","."); echo $format; ?>%</td>
                      <td title="Terisi jika Jawaban Akhir A atau AA" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $subk['link_bukti0ev']; ?>" target="_blank"><?php echo $subk['link_bukti0ev']; ?></a>
                                </td>
                      <td class="text-center align-middle" style="width: 30px">
                                 <div <?php 
                              if ($subk['status_data'] == "1"){echo "";} elseif ($subk['status_data'] == "0"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($subk['status_data1'] == "0"){echo "";} elseif ($subk['status_data1'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($subk['perbaikan0'] == "1" && $this->session->userdata('id_role') == "1"){echo "";} elseif ($subk['perbaikan0'] == "0" && $this->session->userdata('id_role') == "1"){echo "Hidden";} else {echo "Hidden";}; ?> class= "btn btn-primary btn-xs" data-toggle="modal" data-target="#EditDataSub<?php echo $subk['id_ev0']; ?>"><i class="fas fa-edit"></i></div></td>
                     

                    </tr>

                      <?php endforeach; ?>

                    <tr class="expandable-body">
                      <td colspan="13">
                        <div class="p-0" style="display: none;">
                          <table class="table table-hover table-bordered">
                            <thead class="table-secondary">


                              

                    <tr>
                      <th class="text-center align-middle" style="width: 20px" >Kode</th>
                      <th class="text-center align-middle" style="width: 200px">Kriteria yang dinilai</th>
                      <th class="text-center align-middle" style="width: 50px" >Jawaban PM</th>
                      <th class="text-center align-middle" style="width: 150px" colspan="2">Link Bukti PM</th>
                      <th class="text-center align-middle" style="width: 50px" >Jawaban</th>
                      <th class="text-center align-middle" style="width: 200px">Catatan Evaluasi</th>
                      <th class="text-center align-middle" style="width: 150px" >Perbaikan</th>
                      <th class="text-center align-middle" style="width: 20px" >Aksi</th>
                      
                      
                  </thead>
                            <tbody>

                       
                              <?php foreach ($sub1b as $krit): ?>
                              
                             <tr data-widget="expandable-table " aria-expanded="false">
                                <td class="text-center" ><?php echo $krit['kd_aspek']; ?></td>
                                <td class="text-justify" style="width: 350px">
                                  <i class="expandable-table-caret"></i>
                                 <?php echo $krit['uraian_aspek']; ?>
                                </td>
                                <td title="<?php echo $krit['uraian_jawaban1']; ?>" <?php 
                                 if ($krit['opsi5'] == "0"){echo "";} elseif ($krit['opsi3'] == "0.5"){echo "";} elseif ($krit['opsi1'] == "1"){echo "";} elseif ($krit['opsi4'] == "0.33"){echo "";} elseif ($krit['opsi2'] == "0.66"){echo "";} else {echo "hidden";}; ?> class="text-center align-middle"><?php 
                                if ($krit['jawaban1'] == "0"){echo "Tidak";} elseif ($krit['jawaban1'] == "0.5"){echo "Sebagian";} elseif ($krit['jawaban1'] == "1"){echo "Ya";} elseif ($krit['jawaban1'] == "0.33"){echo "Sebagian Kecil";} elseif ($krit['jawaban1'] == "0.66"){echo "Sebagian Besar";} else {echo "Y/T";}; ?> </td>
                                <td title="<?php echo $krit['dok_pendukung2']; ?>" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_bukti']; ?>" target="_blank"><?php echo $krit['link_bukti']; ?></a>
                                </td>
                                <td title="<?php echo $krit['catatan']; ?>" class="text-truncate align-middle" style="max-width: 75px;" style="width: 75px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_bukti2']; ?>" target="_blank"><?php echo $krit['link_bukti2']; ?></a>
                                </td> 
                                <td title="<?php echo $krit['catatan']; ?>" <?php 
                                 if ($krit['opsi5'] == "0"){echo "";} elseif ($krit['opsi3'] == "0.5"){echo "";} elseif ($krit['opsi1'] == "1"){echo "";} elseif ($krit['opsi4'] == "0.33"){echo "";} elseif ($krit['opsi2'] == "0.66"){echo "";} else {echo "hidden";}; ?> class="text-center align-middle"><?php 
                                if ($krit['jawaban2'] == "0"){echo "Tidak";} elseif ($krit['jawaban2'] == "0.5"){echo "Sebagian";} elseif ($krit['jawaban2'] == "1"){echo "Ya";} elseif ($krit['jawaban2'] == "0.33"){echo "Sebagian Kecil";} elseif ($krit['jawaban2'] == "0.66"){echo "Sebagian Besar";} else {echo "Y/T";}; ?> </td>
                                <td class="text-justify" style="width: 350px">
                                  <i class="expandable-table-caret"></i>
                                 <?php echo $krit['catatan_ev']; ?>
                                </td>
                              <td title="<?php echo $krit['dok_pendukung2']; ?>" class="text-truncate align-middle" style="max-width: 50px;" style="width: 50px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_buktiev']; ?>" target="_blank"><?php echo $krit['link_buktiev']; ?></a>
                                </td>
                               <td  class="text-center align-middle" style="width: 30px">
                                 <div <?php 
                              if ($krit['status_data'] == "1"){echo "";} elseif ($krit['status_data'] == "0"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($krit['status_data1'] == "0"){echo "";} elseif ($krit['status_data1'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($krit['perbaikan'] == "1" && $this->session->userdata('id_role') == "1"){echo "";} elseif ($krit['perbaikan'] == "0" && $this->session->userdata('id_role') == "1"){echo "Hidden";} else {echo "Hidden";}; ?> class= "btn btn-success btn-xs" data-toggle="modal" data-target="#EditData<?php echo $krit['id_ev']; ?>"><i class="fas fa-edit"></i></div></td>
                              
                              </tr>
                              
                            
                               <?php endforeach; ?>
                     
                           
                            </tbody>
                          </table>
                        </div>
                      </td>
                    </tr>
                              
                      
                    <?php foreach ($sub1ci as $subk): ?>

                     <tr data-widget="expandable-table" aria-expanded="false">
                      <td class="text-center align-middle"><?php echo $subk['kd_subkomponen']; ?></td>
                      <td class="text-justify">
                        <i class="expandable-table-caret fas fa-caret-right fa-fw"></i>
                        <?php echo $subk['uraian_subkomponen']; ?>
                      </td>
                      <td title="<?php echo $subk['uraian_jawaban0']; ?>" class="text-center align-middle"><?php 
                      if ($subk['jawaban0'] == "100"){echo "AA";} elseif ($subk['jawaban0'] == "90"){echo "A";} elseif ($subk['jawaban0'] == "80"){echo "BB";} elseif ($subk['jawaban0'] == "70"){echo "B";} elseif ($subk['jawaban0'] == "60"){echo "CC";} elseif ($subk['jawaban0'] == "50"){echo "C";} elseif ($subk['jawaban0'] == "30"){echo "D";} elseif ($subk['jawaban0'] == "0"){echo "E";} else {echo "";}; ?></td>
                      <td title="Terisi jika Jawaban Akhir A atau AA" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $subk['link_bukti0']; ?>" target="_blank"><?php echo $subk['link_bukti0']; ?></a>
                                </td>

                      <td class="text-center align-middle"><?php echo $subk['bobot2']; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['skorpersen'],2,",","."); echo $format; ?>%</td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['skor'],2,",","."); echo $format; ?></td>
                      <td title="<?php echo $subk['dok_pendukung']; ?>" class="text-center align-middle"><?php echo $subk['jawabanantara']; ?></td>
                      <td title="<?php echo $subk['catatan_ev0']; ?>" class="text-center align-middle"><?php 
                      if ($subk['jawaban0ev'] == "100"){echo "AA";} elseif ($subk['jawaban0ev'] == "90"){echo "A";} elseif ($subk['jawaban0ev'] == "80"){echo "BB";} elseif ($subk['jawaban0ev'] == "70"){echo "B";} elseif ($subk['jawaban0ev'] == "60"){echo "CC";} elseif ($subk['jawaban0ev'] == "50"){echo "C";} elseif ($subk['jawaban0ev'] == "30"){echo "D";} elseif ($subk['jawaban0ev'] == "0"){echo "E";} else {echo "";}; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format((float)$subk['nilai'],2,",","."); echo $format; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['nilaipersen'],2,",","."); echo $format; ?>%</td>
                      <td title="Terisi jika Jawaban Akhir A atau AA" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $subk['link_bukti0ev']; ?>" target="_blank"><?php echo $subk['link_bukti0ev']; ?></a>
                                </td>
                      <td class="text-center align-middle" style="width: 30px">
                                 <div <?php 
                              if ($subk['status_data'] == "1"){echo "";} elseif ($subk['status_data'] == "0"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($subk['status_data1'] == "0"){echo "";} elseif ($subk['status_data1'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($subk['perbaikan0'] == "1" && $this->session->userdata('id_role') == "1"){echo "";} elseif ($subk['perbaikan0'] == "0" && $this->session->userdata('id_role') == "1"){echo "Hidden";} else {echo "Hidden";}; ?> class= "btn btn-primary btn-xs" data-toggle="modal" data-target="#EditDataSub<?php echo $subk['id_ev0']; ?>"><i class="fas fa-edit"></i></div></td>
                     

                    </tr>

                      <?php endforeach; ?>

                    <tr class="expandable-body">
                      <td colspan="13">
                        <div class="p-0" style="display: none;">
                          <table class="table table-hover table-bordered">
                            <thead class="table-secondary">


                              

                    <tr>
                      <th class="text-center align-middle" style="width: 20px" >Kode</th>
                      <th class="text-center align-middle" style="width: 200px">Kriteria yang dinilai</th>
                      <th class="text-center align-middle" style="width: 50px" >Jawaban PM</th>
                      <th class="text-center align-middle" style="width: 150px" colspan="2">Link Bukti PM</th>
                      <th class="text-center align-middle" style="width: 50px" >Jawaban</th>
                      <th class="text-center align-middle" style="width: 200px">Catatan Evaluasi</th>
                      <th class="text-center align-middle" style="width: 150px" >Perbaikan</th>
                      <th class="text-center align-middle" style="width: 20px" >Aksi</th>
                      
                      
                  </thead>
                            <tbody>

                       
                              <?php foreach ($sub1c as $krit): ?>
                              
                              <tr data-widget="expandable-table " aria-expanded="false">
                                <td class="text-center" ><?php echo $krit['kd_aspek']; ?></td>
                                <td class="text-justify" style="width: 350px">
                                  <i class="expandable-table-caret"></i>
                                 <?php echo $krit['uraian_aspek']; ?>
                                </td>
                                <td title="<?php echo $krit['uraian_jawaban1']; ?>" <?php 
                                 if ($krit['opsi5'] == "0"){echo "";} elseif ($krit['opsi3'] == "0.5"){echo "";} elseif ($krit['opsi1'] == "1"){echo "";} elseif ($krit['opsi4'] == "0.33"){echo "";} elseif ($krit['opsi2'] == "0.66"){echo "";} else {echo "hidden";}; ?> class="text-center align-middle"><?php 
                                if ($krit['jawaban1'] == "0"){echo "Tidak";} elseif ($krit['jawaban1'] == "0.5"){echo "Sebagian";} elseif ($krit['jawaban1'] == "1"){echo "Ya";} elseif ($krit['jawaban1'] == "0.33"){echo "Sebagian Kecil";} elseif ($krit['jawaban1'] == "0.66"){echo "Sebagian Besar";} else {echo "Y/T";}; ?> </td>
                                <td title="<?php echo $krit['dok_pendukung2']; ?>" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_bukti']; ?>" target="_blank"><?php echo $krit['link_bukti']; ?></a>
                                </td>
                                <td title="<?php echo $krit['catatan']; ?>" class="text-truncate align-middle" style="max-width: 75px;" style="width: 75px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_bukti2']; ?>" target="_blank"><?php echo $krit['link_bukti2']; ?></a>
                                </td> 
                                <td title="<?php echo $krit['catatan']; ?>" <?php 
                                 if ($krit['opsi5'] == "0"){echo "";} elseif ($krit['opsi3'] == "0.5"){echo "";} elseif ($krit['opsi1'] == "1"){echo "";} elseif ($krit['opsi4'] == "0.33"){echo "";} elseif ($krit['opsi2'] == "0.66"){echo "";} else {echo "hidden";}; ?> class="text-center align-middle"><?php 
                                if ($krit['jawaban2'] == "0"){echo "Tidak";} elseif ($krit['jawaban2'] == "0.5"){echo "Sebagian";} elseif ($krit['jawaban2'] == "1"){echo "Ya";} elseif ($krit['jawaban2'] == "0.33"){echo "Sebagian Kecil";} elseif ($krit['jawaban2'] == "0.66"){echo "Sebagian Besar";} else {echo "Y/T";}; ?> </td>
                                <td class="text-justify" style="width: 350px">
                                  <i class="expandable-table-caret"></i>
                                 <?php echo $krit['catatan_ev']; ?>
                                </td>
                              <td title="<?php echo $krit['dok_pendukung2']; ?>" class="text-truncate align-middle" style="max-width: 50px;" style="width: 50px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_buktiev']; ?>" target="_blank"><?php echo $krit['link_buktiev']; ?></a>
                                </td>
                               <td  class="text-center align-middle" style="width: 30px">
                                 <div <?php 
                              if ($krit['status_data'] == "1"){echo "";} elseif ($krit['status_data'] == "0"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($krit['status_data1'] == "0"){echo "";} elseif ($krit['status_data1'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($krit['perbaikan'] == "1" && $this->session->userdata('id_role') == "1"){echo "";} elseif ($krit['perbaikan'] == "0" && $this->session->userdata('id_role') == "1"){echo "Hidden";} else {echo "Hidden";}; ?> class= "btn btn-success btn-xs" data-toggle="modal" data-target="#EditData<?php echo $krit['id_ev']; ?>"><i class="fas fa-edit"></i></div></td>
                              
                              </tr>
                              
                            
                               <?php endforeach; ?>
                     
                           
                            </tbody>
                          </table>
                        </div>
                      </td>
                    </tr>


                           
                            </tbody>
                          </table>
                        </div>
                      </td>
                    </tr>

                    
                    <?php foreach ($kom2 as $kom): ?>

                     <tr data-widget="expandable-table" aria-expanded="true">
                      <td class="text-center align-middle"><?php echo $kom['kd_komponen']; ?></td>
                      <td>
                        <i class="expandable-table-caret fas fa-caret-right fa-fw"></i>
                        <?php echo $kom['uraian_komponen']; ?>
                      </td>
                      <td class="text-center align-middle"><?php echo $kom['bobot']; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format((float)$kom['nilaik'],2,",","."); echo $format; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format((float)$kom['nilaikpersen'],2,",","."); echo $format; ?>%</td>
                     
                    </tr>

                  <?php endforeach; ?>

                    <tr class="expandable-body">
                      <td colspan="5">
                        <div class="p-0" style="display: none;">
                          <table class="table table-hover table-bordered">
                            <thead class="table-secondary">
                    <tr>
                      <th class="text-center align-middle" style="width: 50px" >Kode</th>
                      <th class="text-center align-middle" style="width: 950px">Subkomponen</th>
                      <th class="text-center align-middle" style="width: 50px" >Nilai Akhir PM</th>
                      <th class="text-center align-middle" style="width: 20px" >Link Bukti PM</th>
                      <th class="text-center align-middle" style="width: 50px" >Bobot</th>
                      <th class="text-center align-middle" style="width: 50px" colspan="2" >Keberadaan, Kualitas dan Pemanfaatan</th>
                      <th class="text-center align-middle" style="width: 50px" >Jwbn Antara</th>
                      <th class="text-center align-middle" style="width: 50px" >Nilai Akhir</th>
                      <th class="text-center align-middle" style="width: 50px" colspan="2" >Nilai Akuntabilitas Kinerja</th>
                      <th class="text-center align-middle" style="width: 20px" >Perbaikan</th>
                      <th class="text-center align-middle" style="width: 20px" >Aksi</th>
                      
                      
                      </tr>
                  </thead>
                            
                  <tbody>
                    
                    <?php foreach ($sub2ai as $subk): ?>

                     <tr data-widget="expandable-table" aria-expanded="false">
                      <td class="text-center align-middle"><?php echo $subk['kd_subkomponen']; ?></td>
                      <td class="text-justify">
                        <i class="expandable-table-caret fas fa-caret-right fa-fw"></i>
                        <?php echo $subk['uraian_subkomponen']; ?>
                      </td>
                      <td title="<?php echo $subk['uraian_jawaban0']; ?>" class="text-center align-middle"><?php 
                      if ($subk['jawaban0'] == "100"){echo "AA";} elseif ($subk['jawaban0'] == "90"){echo "A";} elseif ($subk['jawaban0'] == "80"){echo "BB";} elseif ($subk['jawaban0'] == "70"){echo "B";} elseif ($subk['jawaban0'] == "60"){echo "CC";} elseif ($subk['jawaban0'] == "50"){echo "C";} elseif ($subk['jawaban0'] == "30"){echo "D";} elseif ($subk['jawaban0'] == "0"){echo "E";} else {echo "";}; ?></td>
                      <td title="Terisi jika Jawaban Akhir A atau AA" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $subk['link_bukti0']; ?>" target="_blank"><?php echo $subk['link_bukti0']; ?></a>
                                </td>

                      <td class="text-center align-middle"><?php echo $subk['bobot2']; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['skorpersen'],2,",","."); echo $format; ?>%</td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['skor'],2,",","."); echo $format; ?></td>
                      <td title="<?php echo $subk['dok_pendukung']; ?>" class="text-center align-middle"><?php echo $subk['jawabanantara']; ?></td>
                      <td title="<?php echo $subk['catatan_ev0']; ?>" class="text-center align-middle"><?php 
                      if ($subk['jawaban0ev'] == "100"){echo "AA";} elseif ($subk['jawaban0ev'] == "90"){echo "A";} elseif ($subk['jawaban0ev'] == "80"){echo "BB";} elseif ($subk['jawaban0ev'] == "70"){echo "B";} elseif ($subk['jawaban0ev'] == "60"){echo "CC";} elseif ($subk['jawaban0ev'] == "50"){echo "C";} elseif ($subk['jawaban0ev'] == "30"){echo "D";} elseif ($subk['jawaban0ev'] == "0"){echo "E";} else {echo "";}; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format((float)$subk['nilai'],2,",","."); echo $format; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['nilaipersen'],2,",","."); echo $format; ?>%</td>
                      <td title="Terisi jika Jawaban Akhir A atau AA" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $subk['link_bukti0ev']; ?>" target="_blank"><?php echo $subk['link_bukti0ev']; ?></a>
                                </td>
                      <td class="text-center align-middle" style="width: 30px">
                                 <div <?php 
                              if ($subk['status_data'] == "1"){echo "";} elseif ($subk['status_data'] == "0"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($subk['status_data1'] == "0"){echo "";} elseif ($subk['status_data1'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($subk['perbaikan0'] == "1" && $this->session->userdata('id_role') == "1"){echo "";} elseif ($subk['perbaikan0'] == "0" && $this->session->userdata('id_role') == "1"){echo "Hidden";} else {echo "Hidden";}; ?> class= "btn btn-primary btn-xs" data-toggle="modal" data-target="#EditDataSub<?php echo $subk['id_ev0']; ?>"><i class="fas fa-edit"></i></div></td>
                     

                    </tr>

                      <?php endforeach; ?>

                    <tr class="expandable-body">
                      <td colspan="13">
                        <div class="p-0" style="display: none;">
                          <table class="table table-hover table-bordered">
                            <thead class="table-secondary">


                              

                    <tr>
                      <th class="text-center align-middle" style="width: 20px" >Kode</th>
                      <th class="text-center align-middle" style="width: 200px">Kriteria yang dinilai</th>
                      <th class="text-center align-middle" style="width: 50px" >Jawaban PM</th>
                      <th class="text-center align-middle" style="width: 100px" colspan="2">Link Bukti PM</th>
                      <th class="text-center align-middle" style="width: 50px" >Jawaban</th>
                      <th class="text-center align-middle" style="width: 200px">Catatan Evaluasi</th>
                      <th class="text-center align-middle" style="width: 100px" >Perbaikan</th>
                      <th class="text-center align-middle" style="width: 20px" >Aksi</th>
                      
                      
                  </thead>
                            <tbody>

                       
                              <?php foreach ($sub2a as $krit): ?>
                              
                              <tr data-widget="expandable-table " aria-expanded="false">
                                <td class="text-center" ><?php echo $krit['kd_aspek']; ?></td>
                                <td class="text-justify" style="width: 350px">
                                  <i class="expandable-table-caret"></i>
                                 <?php echo $krit['uraian_aspek']; ?>
                                </td>
                                <td title="<?php echo $krit['uraian_jawaban1']; ?>" <?php 
                                 if ($krit['opsi5'] == "0"){echo "";} elseif ($krit['opsi3'] == "0.5"){echo "";} elseif ($krit['opsi1'] == "1"){echo "";} elseif ($krit['opsi4'] == "0.33"){echo "";} elseif ($krit['opsi2'] == "0.66"){echo "";} else {echo "hidden";}; ?> class="text-center align-middle"><?php 
                                if ($krit['jawaban1'] == "0"){echo "Tidak";} elseif ($krit['jawaban1'] == "0.5"){echo "Sebagian";} elseif ($krit['jawaban1'] == "1"){echo "Ya";} elseif ($krit['jawaban1'] == "0.33"){echo "Sebagian Kecil";} elseif ($krit['jawaban1'] == "0.66"){echo "Sebagian Besar";} else {echo "Y/T";}; ?> </td>
                                <td title="<?php echo $krit['dok_pendukung2']; ?>" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_bukti']; ?>" target="_blank"><?php echo $krit['link_bukti']; ?></a>
                                </td>
                                <td title="<?php echo $krit['catatan']; ?>" class="text-truncate align-middle" style="max-width: 75px;" style="width: 75px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_bukti2']; ?>" target="_blank"><?php echo $krit['link_bukti2']; ?></a>
                                </td> 
                                <td title="<?php echo $krit['catatan']; ?>" <?php 
                                 if ($krit['opsi5'] == "0"){echo "";} elseif ($krit['opsi3'] == "0.5"){echo "";} elseif ($krit['opsi1'] == "1"){echo "";} elseif ($krit['opsi4'] == "0.33"){echo "";} elseif ($krit['opsi2'] == "0.66"){echo "";} else {echo "hidden";}; ?> class="text-center align-middle"><?php 
                                if ($krit['jawaban2'] == "0"){echo "Tidak";} elseif ($krit['jawaban2'] == "0.5"){echo "Sebagian";} elseif ($krit['jawaban2'] == "1"){echo "Ya";} elseif ($krit['jawaban2'] == "0.33"){echo "Sebagian Kecil";} elseif ($krit['jawaban2'] == "0.66"){echo "Sebagian Besar";} else {echo "Y/T";}; ?> </td>
                                <td class="text-justify" style="width: 350px">
                                  <i class="expandable-table-caret"></i>
                                 <?php echo $krit['catatan_ev']; ?>
                                </td>
                              <td title="<?php echo $krit['dok_pendukung2']; ?>" class="text-truncate align-middle" style="max-width: 50px;" style="width: 50px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_buktiev']; ?>" target="_blank"><?php echo $krit['link_buktiev']; ?></a>
                                </td>
                               <td  class="text-center align-middle" style="width: 30px">
                                 <div <?php 
                              if ($krit['status_data'] == "1"){echo "";} elseif ($krit['status_data'] == "0"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($krit['status_data1'] == "0"){echo "";} elseif ($krit['status_data1'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($krit['perbaikan'] == "1" && $this->session->userdata('id_role') == "1"){echo "";} elseif ($krit['perbaikan'] == "0" && $this->session->userdata('id_role') == "1"){echo "Hidden";} else {echo "Hidden";}; ?> class= "btn btn-success btn-xs" data-toggle="modal" data-target="#EditData<?php echo $krit['id_ev']; ?>"><i class="fas fa-edit"></i></div></td>
                              
                              </tr>
                              
                            
                               <?php endforeach; ?>
                     
                           
                            </tbody>
                          </table>
                        </div>
                      </td>
                    </tr>



                       <?php foreach ($sub2bi as $subk): ?>

                     <tr data-widget="expandable-table" aria-expanded="false">
                      <td class="text-center align-middle"><?php echo $subk['kd_subkomponen']; ?></td>
                      <td class="text-justify">
                        <i class="expandable-table-caret fas fa-caret-right fa-fw"></i>
                        <?php echo $subk['uraian_subkomponen']; ?>
                      </td>
                      <td title="<?php echo $subk['uraian_jawaban0']; ?>" class="text-center align-middle"><?php 
                      if ($subk['jawaban0'] == "100"){echo "AA";} elseif ($subk['jawaban0'] == "90"){echo "A";} elseif ($subk['jawaban0'] == "80"){echo "BB";} elseif ($subk['jawaban0'] == "70"){echo "B";} elseif ($subk['jawaban0'] == "60"){echo "CC";} elseif ($subk['jawaban0'] == "50"){echo "C";} elseif ($subk['jawaban0'] == "30"){echo "D";} elseif ($subk['jawaban0'] == "0"){echo "E";} else {echo "";}; ?></td>
                      <td title="Terisi jika Jawaban Akhir A atau AA" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $subk['link_bukti0']; ?>" target="_blank"><?php echo $subk['link_bukti0']; ?></a>
                                </td>

                      <td class="text-center align-middle"><?php echo $subk['bobot2']; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['skorpersen'],2,",","."); echo $format; ?>%</td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['skor'],2,",","."); echo $format; ?></td>
                      <td title="<?php echo $subk['dok_pendukung']; ?>" class="text-center align-middle"><?php echo $subk['jawabanantara']; ?></td>
                      <td title="<?php echo $subk['catatan_ev0']; ?>" class="text-center align-middle"><?php 
                      if ($subk['jawaban0ev'] == "100"){echo "AA";} elseif ($subk['jawaban0ev'] == "90"){echo "A";} elseif ($subk['jawaban0ev'] == "80"){echo "BB";} elseif ($subk['jawaban0ev'] == "70"){echo "B";} elseif ($subk['jawaban0ev'] == "60"){echo "CC";} elseif ($subk['jawaban0ev'] == "50"){echo "C";} elseif ($subk['jawaban0ev'] == "30"){echo "D";} elseif ($subk['jawaban0ev'] == "0"){echo "E";} else {echo "";}; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format((float)$subk['nilai'],2,",","."); echo $format; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['nilaipersen'],2,",","."); echo $format; ?>%</td>
                      <td title="Terisi jika Jawaban Akhir A atau AA" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $subk['link_bukti0ev']; ?>" target="_blank"><?php echo $subk['link_bukti0ev']; ?></a>
                                </td>
                      <td class="text-center align-middle" style="width: 30px">
                                 <div <?php 
                              if ($subk['status_data'] == "1"){echo "";} elseif ($subk['status_data'] == "0"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($subk['status_data1'] == "0"){echo "";} elseif ($subk['status_data1'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($subk['perbaikan0'] == "1" && $this->session->userdata('id_role') == "1"){echo "";} elseif ($subk['perbaikan0'] == "0" && $this->session->userdata('id_role') == "1"){echo "Hidden";} else {echo "Hidden";}; ?> class= "btn btn-primary btn-xs" data-toggle="modal" data-target="#EditDataSub<?php echo $subk['id_ev0']; ?>"><i class="fas fa-edit"></i></div></td>
                     

                    </tr>

                      <?php endforeach; ?>

                    <tr class="expandable-body">
                      <td colspan="13">
                        <div class="p-0" style="display: none;">
                          <table class="table table-hover table-bordered">
                            <thead class="table-secondary">


                              

                    <tr>
                      <th class="text-center align-middle" style="width: 20px" >Kode</th>
                      <th class="text-center align-middle" style="width: 200px">Kriteria yang dinilai</th>
                      <th class="text-center align-middle" style="width: 50px" >Jawaban PM</th>
                      <th class="text-center align-middle" style="width: 150px" colspan="2">Link Bukti PM</th>
                      <th class="text-center align-middle" style="width: 50px" >Jawaban</th>
                      <th class="text-center align-middle" style="width: 200px">Catatan Evaluasi</th>
                      <th class="text-center align-middle" style="width: 150px" >Perbaikan</th>
                      <th class="text-center align-middle" style="width: 20px" >Aksi</th>
                      
                      
                  </thead>
                            <tbody>

                       
                              <?php foreach ($sub2b as $krit): ?>
                              
                              <tr data-widget="expandable-table " aria-expanded="false">
                                <td class="text-center" ><?php echo $krit['kd_aspek']; ?></td>
                                <td class="text-justify" style="width: 350px">
                                  <i class="expandable-table-caret"></i>
                                 <?php echo $krit['uraian_aspek']; ?>
                                </td>
                                <td title="<?php echo $krit['uraian_jawaban1']; ?>" <?php 
                                 if ($krit['opsi5'] == "0"){echo "";} elseif ($krit['opsi3'] == "0.5"){echo "";} elseif ($krit['opsi1'] == "1"){echo "";} elseif ($krit['opsi4'] == "0.33"){echo "";} elseif ($krit['opsi2'] == "0.66"){echo "";} else {echo "hidden";}; ?> class="text-center align-middle"><?php 
                                if ($krit['jawaban1'] == "0"){echo "Tidak";} elseif ($krit['jawaban1'] == "0.5"){echo "Sebagian";} elseif ($krit['jawaban1'] == "1"){echo "Ya";} elseif ($krit['jawaban1'] == "0.33"){echo "Sebagian Kecil";} elseif ($krit['jawaban1'] == "0.66"){echo "Sebagian Besar";} else {echo "Y/T";}; ?> </td>
                                <td title="<?php echo $krit['dok_pendukung2']; ?>" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_bukti']; ?>" target="_blank"><?php echo $krit['link_bukti']; ?></a>
                                </td>
                                <td title="<?php echo $krit['catatan']; ?>" class="text-truncate align-middle" style="max-width: 75px;" style="width: 75px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_bukti2']; ?>" target="_blank"><?php echo $krit['link_bukti2']; ?></a>
                                </td> 
                                <td title="<?php echo $krit['catatan']; ?>" <?php 
                                 if ($krit['opsi5'] == "0"){echo "";} elseif ($krit['opsi3'] == "0.5"){echo "";} elseif ($krit['opsi1'] == "1"){echo "";} elseif ($krit['opsi4'] == "0.33"){echo "";} elseif ($krit['opsi2'] == "0.66"){echo "";} else {echo "hidden";}; ?> class="text-center align-middle"><?php 
                                if ($krit['jawaban2'] == "0"){echo "Tidak";} elseif ($krit['jawaban2'] == "0.5"){echo "Sebagian";} elseif ($krit['jawaban2'] == "1"){echo "Ya";} elseif ($krit['jawaban2'] == "0.33"){echo "Sebagian Kecil";} elseif ($krit['jawaban2'] == "0.66"){echo "Sebagian Besar";} else {echo "Y/T";}; ?> </td>
                                <td class="text-justify" style="width: 350px">
                                  <i class="expandable-table-caret"></i>
                                 <?php echo $krit['catatan_ev']; ?>
                                </td>
                              <td title="<?php echo $krit['dok_pendukung2']; ?>" class="text-truncate align-middle" style="max-width: 50px;" style="width: 50px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_buktiev']; ?>" target="_blank"><?php echo $krit['link_buktiev']; ?></a>
                                </td>
                               <td  class="text-center align-middle" style="width: 30px">
                                 <div <?php 
                              if ($krit['status_data'] == "1"){echo "";} elseif ($krit['status_data'] == "0"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($krit['status_data1'] == "0"){echo "";} elseif ($krit['status_data1'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($krit['perbaikan'] == "1" && $this->session->userdata('id_role') == "1"){echo "";} elseif ($krit['perbaikan'] == "0" && $this->session->userdata('id_role') == "1"){echo "Hidden";} else {echo "Hidden";}; ?> class= "btn btn-success btn-xs" data-toggle="modal" data-target="#EditData<?php echo $krit['id_ev']; ?>"><i class="fas fa-edit"></i></div></td>
                              
                              </tr>
                              
                            
                               <?php endforeach; ?>
                     
                           
                            </tbody>
                          </table>
                        </div>
                      </td>
                    </tr>
                              
                      
                    <?php foreach ($sub2ci as $subk): ?>

                     <tr data-widget="expandable-table" aria-expanded="false">
                      <td class="text-center align-middle"><?php echo $subk['kd_subkomponen']; ?></td>
                      <td class="text-justify">
                        <i class="expandable-table-caret fas fa-caret-right fa-fw"></i>
                        <?php echo $subk['uraian_subkomponen']; ?>
                      </td>
                      <td title="<?php echo $subk['uraian_jawaban0']; ?>" class="text-center align-middle"><?php 
                      if ($subk['jawaban0'] == "100"){echo "AA";} elseif ($subk['jawaban0'] == "90"){echo "A";} elseif ($subk['jawaban0'] == "80"){echo "BB";} elseif ($subk['jawaban0'] == "70"){echo "B";} elseif ($subk['jawaban0'] == "60"){echo "CC";} elseif ($subk['jawaban0'] == "50"){echo "C";} elseif ($subk['jawaban0'] == "30"){echo "D";} elseif ($subk['jawaban0'] == "0"){echo "E";} else {echo "";}; ?></td>
                      <td title="Terisi jika Jawaban Akhir A atau AA" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $subk['link_bukti0']; ?>" target="_blank"><?php echo $subk['link_bukti0']; ?></a>
                                </td>

                      <td class="text-center align-middle"><?php echo $subk['bobot2']; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['skorpersen'],2,",","."); echo $format; ?>%</td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['skor'],2,",","."); echo $format; ?></td>
                      <td title="<?php echo $subk['dok_pendukung']; ?>" class="text-center align-middle"><?php echo $subk['jawabanantara']; ?></td>
                      <td title="<?php echo $subk['catatan_ev0']; ?>" class="text-center align-middle"><?php 
                      if ($subk['jawaban0ev'] == "100"){echo "AA";} elseif ($subk['jawaban0ev'] == "90"){echo "A";} elseif ($subk['jawaban0ev'] == "80"){echo "BB";} elseif ($subk['jawaban0ev'] == "70"){echo "B";} elseif ($subk['jawaban0ev'] == "60"){echo "CC";} elseif ($subk['jawaban0ev'] == "50"){echo "C";} elseif ($subk['jawaban0ev'] == "30"){echo "D";} elseif ($subk['jawaban0ev'] == "0"){echo "E";} else {echo "";}; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format((float)$subk['nilai'],2,",","."); echo $format; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['nilaipersen'],2,",","."); echo $format; ?>%</td>
                      <td title="Terisi jika Jawaban Akhir A atau AA" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $subk['link_bukti0ev']; ?>" target="_blank"><?php echo $subk['link_bukti0ev']; ?></a>
                                </td>
                      <td class="text-center align-middle" style="width: 30px">
                                 <div <?php 
                              if ($subk['status_data'] == "1"){echo "";} elseif ($subk['status_data'] == "0"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($subk['status_data1'] == "0"){echo "";} elseif ($subk['status_data1'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($subk['perbaikan0'] == "1" && $this->session->userdata('id_role') == "1"){echo "";} elseif ($subk['perbaikan0'] == "0" && $this->session->userdata('id_role') == "1"){echo "Hidden";} else {echo "Hidden";}; ?> class= "btn btn-primary btn-xs" data-toggle="modal" data-target="#EditDataSub<?php echo $subk['id_ev0']; ?>"><i class="fas fa-edit"></i></div></td>
                     

                    </tr>

                      <?php endforeach; ?>

                    <tr class="expandable-body">
                      <td colspan="13">
                        <div class="p-0" style="display: none;">
                          <table class="table table-hover table-bordered">
                            <thead class="table-secondary">


                              

                    <tr>
                      <th class="text-center align-middle" style="width: 20px" >Kode</th>
                      <th class="text-center align-middle" style="width: 200px">Kriteria yang dinilai</th>
                      <th class="text-center align-middle" style="width: 50px" >Jawaban PM</th>
                      <th class="text-center align-middle" style="width: 150px" colspan="2">Link Bukti PM</th>
                      <th class="text-center align-middle" style="width: 50px" >Jawaban</th>
                      <th class="text-center align-middle" style="width: 200px">Catatan Evaluasi</th>
                      <th class="text-center align-middle" style="width: 150px" >Perbaikan</th>
                      <th class="text-center align-middle" style="width: 20px" >Aksi</th>
                      
                      
                  </thead>
                            <tbody>

                       
                              <?php foreach ($sub2c as $krit): ?>
                              
                              <tr data-widget="expandable-table " aria-expanded="false">
                                <td class="text-center" ><?php echo $krit['kd_aspek']; ?></td>
                                <td class="text-justify" style="width: 350px">
                                  <i class="expandable-table-caret"></i>
                                 <?php echo $krit['uraian_aspek']; ?>
                                </td>
                                <td title="<?php echo $krit['uraian_jawaban1']; ?>" <?php 
                                 if ($krit['opsi5'] == "0"){echo "";} elseif ($krit['opsi3'] == "0.5"){echo "";} elseif ($krit['opsi1'] == "1"){echo "";} elseif ($krit['opsi4'] == "0.33"){echo "";} elseif ($krit['opsi2'] == "0.66"){echo "";} else {echo "hidden";}; ?> class="text-center align-middle"><?php 
                                if ($krit['jawaban1'] == "0"){echo "Tidak";} elseif ($krit['jawaban1'] == "0.5"){echo "Sebagian";} elseif ($krit['jawaban1'] == "1"){echo "Ya";} elseif ($krit['jawaban1'] == "0.33"){echo "Sebagian Kecil";} elseif ($krit['jawaban1'] == "0.66"){echo "Sebagian Besar";} else {echo "Y/T";}; ?> </td>
                                <td title="<?php echo $krit['dok_pendukung2']; ?>" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_bukti']; ?>" target="_blank"><?php echo $krit['link_bukti']; ?></a>
                                </td>
                                <td title="<?php echo $krit['catatan']; ?>" class="text-truncate align-middle" style="max-width: 75px;" style="width: 75px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_bukti2']; ?>" target="_blank"><?php echo $krit['link_bukti2']; ?></a>
                                </td> 
                                <td title="<?php echo $krit['catatan']; ?>" <?php 
                                 if ($krit['opsi5'] == "0"){echo "";} elseif ($krit['opsi3'] == "0.5"){echo "";} elseif ($krit['opsi1'] == "1"){echo "";} elseif ($krit['opsi4'] == "0.33"){echo "";} elseif ($krit['opsi2'] == "0.66"){echo "";} else {echo "hidden";}; ?> class="text-center align-middle"><?php 
                                if ($krit['jawaban2'] == "0"){echo "Tidak";} elseif ($krit['jawaban2'] == "0.5"){echo "Sebagian";} elseif ($krit['jawaban2'] == "1"){echo "Ya";} elseif ($krit['jawaban2'] == "0.33"){echo "Sebagian Kecil";} elseif ($krit['jawaban2'] == "0.66"){echo "Sebagian Besar";} else {echo "Y/T";}; ?> </td>
                                <td class="text-justify" style="width: 350px">
                                  <i class="expandable-table-caret"></i>
                                 <?php echo $krit['catatan_ev']; ?>
                                </td>
                              <td title="<?php echo $krit['dok_pendukung2']; ?>" class="text-truncate align-middle" style="max-width: 50px;" style="width: 50px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_buktiev']; ?>" target="_blank"><?php echo $krit['link_buktiev']; ?></a>
                                </td>
                               <td  class="text-center align-middle" style="width: 30px">
                                 <div <?php 
                              if ($krit['status_data'] == "1"){echo "";} elseif ($krit['status_data'] == "0"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($krit['status_data1'] == "0"){echo "";} elseif ($krit['status_data1'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($krit['perbaikan'] == "1" && $this->session->userdata('id_role') == "1"){echo "";} elseif ($krit['perbaikan'] == "0" && $this->session->userdata('id_role') == "1"){echo "Hidden";} else {echo "Hidden";}; ?> class= "btn btn-success btn-xs" data-toggle="modal" data-target="#EditData<?php echo $krit['id_ev']; ?>"><i class="fas fa-edit"></i></div></td>
                              
                              </tr>
                              
                            
                               <?php endforeach; ?>
                     
                           
                            </tbody>
                          </table>
                        </div>
                      </td>
                    </tr>


                           
                            </tbody>
                          </table>
                        </div>
                      </td>
                    </tr>
                    

                    <?php foreach ($kom3 as $kom): ?>

                     <tr data-widget="expandable-table" aria-expanded="true">
                      <td class="text-center align-middle"><?php echo $kom['kd_komponen']; ?></td>
                      <td>
                        <i class="expandable-table-caret fas fa-caret-right fa-fw"></i>
                        <?php echo $kom['uraian_komponen']; ?>
                      </td>
                      <td class="text-center align-middle"><?php echo $kom['bobot']; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format((float)$kom['nilaik'],2,",","."); echo $format; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format((float)$kom['nilaikpersen'],2,",","."); echo $format; ?>%</td>
                     
                    </tr>

                  <?php endforeach; ?>

                    <tr class="expandable-body">
                      <td colspan="5">
                        <div class="p-0" style="display: none;">
                          <table class="table table-hover table-bordered">
                            <thead class="table-secondary">
                    <tr>
                      <th class="text-center align-middle" style="width: 50px" >Kode</th>
                      <th class="text-center align-middle" style="width: 950px">Subkomponen</th>
                      <th class="text-center align-middle" style="width: 50px" >Nilai Akhir PM</th>
                      <th class="text-center align-middle" style="width: 20px" >Link Bukti PM</th>
                      <th class="text-center align-middle" style="width: 50px" >Bobot</th>
                      <th class="text-center align-middle" style="width: 50px" colspan="2" >Keberadaan, Kualitas dan Pemanfaatan</th>
                      <th class="text-center align-middle" style="width: 50px" >Jwbn Antara</th>
                      <th class="text-center align-middle" style="width: 50px" >Nilai Akhir</th>
                      <th class="text-center align-middle" style="width: 50px" colspan="2" >Nilai Akuntabilitas Kinerja</th>
                      <th class="text-center align-middle" style="width: 20px" >Perbaikan</th>
                      <th class="text-center align-middle" style="width: 20px" >Aksi</th>
                      
                      
                      </tr>
                  </thead>
                            
                  <tbody>
                    
                    <?php foreach ($sub3ai as $subk): ?>

                     <tr data-widget="expandable-table" aria-expanded="false">
                      <td class="text-center align-middle"><?php echo $subk['kd_subkomponen']; ?></td>
                      <td class="text-justify">
                        <i class="expandable-table-caret fas fa-caret-right fa-fw"></i>
                        <?php echo $subk['uraian_subkomponen']; ?>
                      </td>
                      <td title="<?php echo $subk['uraian_jawaban0']; ?>" class="text-center align-middle"><?php 
                      if ($subk['jawaban0'] == "100"){echo "AA";} elseif ($subk['jawaban0'] == "90"){echo "A";} elseif ($subk['jawaban0'] == "80"){echo "BB";} elseif ($subk['jawaban0'] == "70"){echo "B";} elseif ($subk['jawaban0'] == "60"){echo "CC";} elseif ($subk['jawaban0'] == "50"){echo "C";} elseif ($subk['jawaban0'] == "30"){echo "D";} elseif ($subk['jawaban0'] == "0"){echo "E";} else {echo "";}; ?></td>
                      <td title="Terisi jika Jawaban Akhir A atau AA" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $subk['link_bukti0']; ?>" target="_blank"><?php echo $subk['link_bukti0']; ?></a>
                                </td>

                      <td class="text-center align-middle"><?php echo $subk['bobot2']; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['skorpersen'],2,",","."); echo $format; ?>%</td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['skor'],2,",","."); echo $format; ?></td>
                      <td title="<?php echo $subk['dok_pendukung']; ?>" class="text-center align-middle"><?php echo $subk['jawabanantara']; ?></td>
                      <td title="<?php echo $subk['catatan_ev0']; ?>" class="text-center align-middle"><?php 
                      if ($subk['jawaban0ev'] == "100"){echo "AA";} elseif ($subk['jawaban0ev'] == "90"){echo "A";} elseif ($subk['jawaban0ev'] == "80"){echo "BB";} elseif ($subk['jawaban0ev'] == "70"){echo "B";} elseif ($subk['jawaban0ev'] == "60"){echo "CC";} elseif ($subk['jawaban0ev'] == "50"){echo "C";} elseif ($subk['jawaban0ev'] == "30"){echo "D";} elseif ($subk['jawaban0ev'] == "0"){echo "E";} else {echo "";}; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format((float)$subk['nilai'],2,",","."); echo $format; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['nilaipersen'],2,",","."); echo $format; ?>%</td>
                      <td title="Terisi jika Jawaban Akhir A atau AA" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $subk['link_bukti0ev']; ?>" target="_blank"><?php echo $subk['link_bukti0ev']; ?></a>
                                </td>
                      <td class="text-center align-middle" style="width: 30px">
                                 <div <?php 
                              if ($subk['status_data'] == "1"){echo "";} elseif ($subk['status_data'] == "0"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($subk['status_data1'] == "0"){echo "";} elseif ($subk['status_data1'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($subk['perbaikan0'] == "1" && $this->session->userdata('id_role') == "1"){echo "";} elseif ($subk['perbaikan0'] == "0" && $this->session->userdata('id_role') == "1"){echo "Hidden";} else {echo "Hidden";}; ?> class= "btn btn-primary btn-xs" data-toggle="modal" data-target="#EditDataSub<?php echo $subk['id_ev0']; ?>"><i class="fas fa-edit"></i></div></td>
                     

                    </tr>

                      <?php endforeach; ?>

                    <tr class="expandable-body">
                      <td colspan="13">
                        <div class="p-0" style="display: none;">
                          <table class="table table-hover table-bordered">
                            <thead class="table-secondary">


                              

                    <tr>
                      <th class="text-center align-middle" style="width: 20px" >Kode</th>
                      <th class="text-center align-middle" style="width: 200px">Kriteria yang dinilai</th>
                      <th class="text-center align-middle" style="width: 50px" >Jawaban PM</th>
                      <th class="text-center align-middle" style="width: 100px" colspan="2">Link Bukti PM</th>
                      <th class="text-center align-middle" style="width: 50px" >Jawaban</th>
                      <th class="text-center align-middle" style="width: 200px">Catatan Evaluasi</th>
                      <th class="text-center align-middle" style="width: 100px" >Perbaikan</th>
                      <th class="text-center align-middle" style="width: 20px" >Aksi</th>
                      
                      
                  </thead>
                            <tbody>

                       
                              <?php foreach ($sub3a as $krit): ?>
                              
                             <tr data-widget="expandable-table " aria-expanded="false">
                                <td class="text-center" ><?php echo $krit['kd_aspek']; ?></td>
                                <td class="text-justify" style="width: 350px">
                                  <i class="expandable-table-caret"></i>
                                 <?php echo $krit['uraian_aspek']; ?>
                                </td>
                                <td title="<?php echo $krit['uraian_jawaban1']; ?>" <?php 
                                 if ($krit['opsi5'] == "0"){echo "";} elseif ($krit['opsi3'] == "0.5"){echo "";} elseif ($krit['opsi1'] == "1"){echo "";} elseif ($krit['opsi4'] == "0.33"){echo "";} elseif ($krit['opsi2'] == "0.66"){echo "";} else {echo "hidden";}; ?> class="text-center align-middle"><?php 
                                if ($krit['jawaban1'] == "0"){echo "Tidak";} elseif ($krit['jawaban1'] == "0.5"){echo "Sebagian";} elseif ($krit['jawaban1'] == "1"){echo "Ya";} elseif ($krit['jawaban1'] == "0.33"){echo "Sebagian Kecil";} elseif ($krit['jawaban1'] == "0.66"){echo "Sebagian Besar";} else {echo "Y/T";}; ?> </td>
                                <td title="<?php echo $krit['dok_pendukung2']; ?>" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_bukti']; ?>" target="_blank"><?php echo $krit['link_bukti']; ?></a>
                                </td>
                                <td title="<?php echo $krit['catatan']; ?>" class="text-truncate align-middle" style="max-width: 75px;" style="width: 75px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_bukti2']; ?>" target="_blank"><?php echo $krit['link_bukti2']; ?></a>
                                </td> 
                                <td title="<?php echo $krit['catatan']; ?>" <?php 
                                 if ($krit['opsi5'] == "0"){echo "";} elseif ($krit['opsi3'] == "0.5"){echo "";} elseif ($krit['opsi1'] == "1"){echo "";} elseif ($krit['opsi4'] == "0.33"){echo "";} elseif ($krit['opsi2'] == "0.66"){echo "";} else {echo "hidden";}; ?> class="text-center align-middle"><?php 
                                if ($krit['jawaban2'] == "0"){echo "Tidak";} elseif ($krit['jawaban2'] == "0.5"){echo "Sebagian";} elseif ($krit['jawaban2'] == "1"){echo "Ya";} elseif ($krit['jawaban2'] == "0.33"){echo "Sebagian Kecil";} elseif ($krit['jawaban2'] == "0.66"){echo "Sebagian Besar";} else {echo "Y/T";}; ?> </td>
                                <td class="text-justify" style="width: 350px">
                                  <i class="expandable-table-caret"></i>
                                 <?php echo $krit['catatan_ev']; ?>
                                </td>
                              <td title="<?php echo $krit['dok_pendukung2']; ?>" class="text-truncate align-middle" style="max-width: 50px;" style="width: 50px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_buktiev']; ?>" target="_blank"><?php echo $krit['link_buktiev']; ?></a>
                                </td>
                               <td  class="text-center align-middle" style="width: 30px">
                                 <div <?php 
                              if ($krit['status_data'] == "1"){echo "";} elseif ($krit['status_data'] == "0"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($krit['status_data1'] == "0"){echo "";} elseif ($krit['status_data1'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($krit['perbaikan'] == "1" && $this->session->userdata('id_role') == "1"){echo "";} elseif ($krit['perbaikan'] == "0" && $this->session->userdata('id_role') == "1"){echo "Hidden";} else {echo "Hidden";}; ?> class= "btn btn-success btn-xs" data-toggle="modal" data-target="#EditData<?php echo $krit['id_ev']; ?>"><i class="fas fa-edit"></i></div></td>
                              
                              </tr>
                              
                            
                               <?php endforeach; ?>
                     
                           
                            </tbody>
                          </table>
                        </div>
                      </td>
                    </tr>



                       <?php foreach ($sub3bi as $subk): ?>

                     <tr data-widget="expandable-table" aria-expanded="false">
                      <td class="text-center align-middle"><?php echo $subk['kd_subkomponen']; ?></td>
                      <td class="text-justify">
                        <i class="expandable-table-caret fas fa-caret-right fa-fw"></i>
                        <?php echo $subk['uraian_subkomponen']; ?>
                      </td>
                      <td title="<?php echo $subk['uraian_jawaban0']; ?>" class="text-center align-middle"><?php 
                      if ($subk['jawaban0'] == "100"){echo "AA";} elseif ($subk['jawaban0'] == "90"){echo "A";} elseif ($subk['jawaban0'] == "80"){echo "BB";} elseif ($subk['jawaban0'] == "70"){echo "B";} elseif ($subk['jawaban0'] == "60"){echo "CC";} elseif ($subk['jawaban0'] == "50"){echo "C";} elseif ($subk['jawaban0'] == "30"){echo "D";} elseif ($subk['jawaban0'] == "0"){echo "E";} else {echo "";}; ?></td>
                      <td title="Terisi jika Jawaban Akhir A atau AA" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $subk['link_bukti0']; ?>" target="_blank"><?php echo $subk['link_bukti0']; ?></a>
                                </td>

                      <td class="text-center align-middle"><?php echo $subk['bobot2']; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['skorpersen'],2,",","."); echo $format; ?>%</td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['skor'],2,",","."); echo $format; ?></td>
                      <td title="<?php echo $subk['dok_pendukung']; ?>" class="text-center align-middle"><?php echo $subk['jawabanantara']; ?></td>
                      <td title="<?php echo $subk['catatan_ev0']; ?>" class="text-center align-middle"><?php 
                      if ($subk['jawaban0ev'] == "100"){echo "AA";} elseif ($subk['jawaban0ev'] == "90"){echo "A";} elseif ($subk['jawaban0ev'] == "80"){echo "BB";} elseif ($subk['jawaban0ev'] == "70"){echo "B";} elseif ($subk['jawaban0ev'] == "60"){echo "CC";} elseif ($subk['jawaban0ev'] == "50"){echo "C";} elseif ($subk['jawaban0ev'] == "30"){echo "D";} elseif ($subk['jawaban0ev'] == "0"){echo "E";} else {echo "";}; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format((float)$subk['nilai'],2,",","."); echo $format; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['nilaipersen'],2,",","."); echo $format; ?>%</td>
                      <td title="Terisi jika Jawaban Akhir A atau AA" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $subk['link_bukti0ev']; ?>" target="_blank"><?php echo $subk['link_bukti0ev']; ?></a>
                                </td>
                      <td class="text-center align-middle" style="width: 30px">
                                 <div <?php 
                              if ($subk['status_data'] == "1"){echo "";} elseif ($subk['status_data'] == "0"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($subk['status_data1'] == "0"){echo "";} elseif ($subk['status_data1'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($subk['perbaikan0'] == "1" && $this->session->userdata('id_role') == "1"){echo "";} elseif ($subk['perbaikan0'] == "0" && $this->session->userdata('id_role') == "1"){echo "Hidden";} else {echo "Hidden";}; ?> class= "btn btn-primary btn-xs" data-toggle="modal" data-target="#EditDataSub<?php echo $subk['id_ev0']; ?>"><i class="fas fa-edit"></i></div></td>
                     

                    </tr>

                      <?php endforeach; ?>

                   <tr class="expandable-body">
                      <td colspan="13">
                        <div class="p-0" style="display: none;">
                          <table class="table table-hover table-bordered">
                            <thead class="table-secondary">


                              

                    <tr>
                      <th class="text-center align-middle" style="width: 20px" >Kode</th>
                      <th class="text-center align-middle" style="width: 200px">Kriteria yang dinilai</th>
                      <th class="text-center align-middle" style="width: 50px" >Jawaban PM</th>
                      <th class="text-center align-middle" style="width: 100px" colspan="2">Link Bukti PM</th>
                      <th class="text-center align-middle" style="width: 50px" >Jawaban</th>
                      <th class="text-center align-middle" style="width: 200px">Catatan Evaluasi</th>
                      <th class="text-center align-middle" style="width: 100px" >Perbaikan</th>
                      <th class="text-center align-middle" style="width: 20px" >Aksi</th>
                      
                      
                  </thead>
                            <tbody>

                       
                              <?php foreach ($sub3b as $krit): ?>
                              
                              <tr data-widget="expandable-table " aria-expanded="false">
                                <td class="text-center" ><?php echo $krit['kd_aspek']; ?></td>
                                <td class="text-justify" style="width: 350px">
                                  <i class="expandable-table-caret"></i>
                                 <?php echo $krit['uraian_aspek']; ?>
                                </td>
                                <td title="<?php echo $krit['uraian_jawaban1']; ?>" <?php 
                                 if ($krit['opsi5'] == "0"){echo "";} elseif ($krit['opsi3'] == "0.5"){echo "";} elseif ($krit['opsi1'] == "1"){echo "";} elseif ($krit['opsi4'] == "0.33"){echo "";} elseif ($krit['opsi2'] == "0.66"){echo "";} else {echo "hidden";}; ?> class="text-center align-middle"><?php 
                                if ($krit['jawaban1'] == "0"){echo "Tidak";} elseif ($krit['jawaban1'] == "0.5"){echo "Sebagian";} elseif ($krit['jawaban1'] == "1"){echo "Ya";} elseif ($krit['jawaban1'] == "0.33"){echo "Sebagian Kecil";} elseif ($krit['jawaban1'] == "0.66"){echo "Sebagian Besar";} else {echo "Y/T";}; ?> </td>
                                <td title="<?php echo $krit['dok_pendukung2']; ?>" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_bukti']; ?>" target="_blank"><?php echo $krit['link_bukti']; ?></a>
                                </td>
                                <td title="<?php echo $krit['catatan']; ?>" class="text-truncate align-middle" style="max-width: 75px;" style="width: 75px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_bukti2']; ?>" target="_blank"><?php echo $krit['link_bukti2']; ?></a>
                                </td> 
                                <td title="<?php echo $krit['catatan']; ?>" <?php 
                                 if ($krit['opsi5'] == "0"){echo "";} elseif ($krit['opsi3'] == "0.5"){echo "";} elseif ($krit['opsi1'] == "1"){echo "";} elseif ($krit['opsi4'] == "0.33"){echo "";} elseif ($krit['opsi2'] == "0.66"){echo "";} else {echo "hidden";}; ?> class="text-center align-middle"><?php 
                                if ($krit['jawaban2'] == "0"){echo "Tidak";} elseif ($krit['jawaban2'] == "0.5"){echo "Sebagian";} elseif ($krit['jawaban2'] == "1"){echo "Ya";} elseif ($krit['jawaban2'] == "0.33"){echo "Sebagian Kecil";} elseif ($krit['jawaban2'] == "0.66"){echo "Sebagian Besar";} else {echo "Y/T";}; ?> </td>
                                <td class="text-justify" style="width: 350px">
                                  <i class="expandable-table-caret"></i>
                                 <?php echo $krit['catatan_ev']; ?>
                                </td>
                              <td title="<?php echo $krit['dok_pendukung2']; ?>" class="text-truncate align-middle" style="max-width: 50px;" style="width: 50px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_buktiev']; ?>" target="_blank"><?php echo $krit['link_buktiev']; ?></a>
                                </td>
                               <td  class="text-center align-middle" style="width: 30px">
                                 <div <?php 
                              if ($krit['status_data'] == "1"){echo "";} elseif ($krit['status_data'] == "0"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($krit['status_data1'] == "0"){echo "";} elseif ($krit['status_data1'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($krit['perbaikan'] == "1" && $this->session->userdata('id_role') == "1"){echo "";} elseif ($krit['perbaikan'] == "0" && $this->session->userdata('id_role') == "1"){echo "Hidden";} else {echo "Hidden";}; ?> class= "btn btn-success btn-xs" data-toggle="modal" data-target="#EditData<?php echo $krit['id_ev']; ?>"><i class="fas fa-edit"></i></div></td>
                              
                              </tr>
                              
                            
                               <?php endforeach; ?>
                     
                           
                            </tbody>
                          </table>
                        </div>
                      </td>
                    </tr>
                              
                      
                    <?php foreach ($sub3ci as $subk): ?>

                     <tr data-widget="expandable-table" aria-expanded="false">
                      <td class="text-center align-middle"><?php echo $subk['kd_subkomponen']; ?></td>
                      <td class="text-justify">
                        <i class="expandable-table-caret fas fa-caret-right fa-fw"></i>
                        <?php echo $subk['uraian_subkomponen']; ?>
                      </td>
                      <td title="<?php echo $subk['uraian_jawaban0']; ?>" class="text-center align-middle"><?php 
                      if ($subk['jawaban0'] == "100"){echo "AA";} elseif ($subk['jawaban0'] == "90"){echo "A";} elseif ($subk['jawaban0'] == "80"){echo "BB";} elseif ($subk['jawaban0'] == "70"){echo "B";} elseif ($subk['jawaban0'] == "60"){echo "CC";} elseif ($subk['jawaban0'] == "50"){echo "C";} elseif ($subk['jawaban0'] == "30"){echo "D";} elseif ($subk['jawaban0'] == "0"){echo "E";} else {echo "";}; ?></td>
                      <td title="Terisi jika Jawaban Akhir A atau AA" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $subk['link_bukti0']; ?>" target="_blank"><?php echo $subk['link_bukti0']; ?></a>
                                </td>

                      <td class="text-center align-middle"><?php echo $subk['bobot2']; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['skorpersen'],2,",","."); echo $format; ?>%</td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['skor'],2,",","."); echo $format; ?></td>
                      <td title="<?php echo $subk['dok_pendukung']; ?>" class="text-center align-middle"><?php echo $subk['jawabanantara']; ?></td>
                      <td title="<?php echo $subk['catatan_ev0']; ?>" class="text-center align-middle"><?php 
                      if ($subk['jawaban0ev'] == "100"){echo "AA";} elseif ($subk['jawaban0ev'] == "90"){echo "A";} elseif ($subk['jawaban0ev'] == "80"){echo "BB";} elseif ($subk['jawaban0ev'] == "70"){echo "B";} elseif ($subk['jawaban0ev'] == "60"){echo "CC";} elseif ($subk['jawaban0ev'] == "50"){echo "C";} elseif ($subk['jawaban0ev'] == "30"){echo "D";} elseif ($subk['jawaban0ev'] == "0"){echo "E";} else {echo "";}; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format((float)$subk['nilai'],2,",","."); echo $format; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['nilaipersen'],2,",","."); echo $format; ?>%</td>
                      <td title="Terisi jika Jawaban Akhir A atau AA" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $subk['link_bukti0ev']; ?>" target="_blank"><?php echo $subk['link_bukti0ev']; ?></a>
                                </td>
                      <td class="text-center align-middle" style="width: 30px">
                                 <div <?php 
                              if ($subk['status_data'] == "1"){echo "";} elseif ($subk['status_data'] == "0"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($subk['status_data1'] == "0"){echo "";} elseif ($subk['status_data1'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($subk['perbaikan0'] == "1" && $this->session->userdata('id_role') == "1"){echo "";} elseif ($subk['perbaikan0'] == "0" && $this->session->userdata('id_role') == "1"){echo "Hidden";} else {echo "Hidden";}; ?> class= "btn btn-primary btn-xs" data-toggle="modal" data-target="#EditDataSub<?php echo $subk['id_ev0']; ?>"><i class="fas fa-edit"></i></div></td>
                     

                    </tr>

                      <?php endforeach; ?>

                    <tr class="expandable-body">
                      <td colspan="13">
                        <div class="p-0" style="display: none;">
                          <table class="table table-hover table-bordered">
                            <thead class="table-secondary">


                              

                    <tr>
                      <th class="text-center align-middle" style="width: 20px" >Kode</th>
                      <th class="text-center align-middle" style="width: 200px">Kriteria yang dinilai</th>
                      <th class="text-center align-middle" style="width: 50px" >Jawaban PM</th>
                      <th class="text-center align-middle" style="width: 100px" colspan="2">Link Bukti PM</th>
                      <th class="text-center align-middle" style="width: 50px" >Jawaban</th>
                      <th class="text-center align-middle" style="width: 200px">Catatan Evaluasi</th>
                      <th class="text-center align-middle" style="width: 100px" >Perbaikan</th>
                      <th class="text-center align-middle" style="width: 20px" >Aksi</th>
                      
                      
                  </thead>
                            <tbody>

                       
                              <?php foreach ($sub3c as $krit): ?>
                              
                             <tr data-widget="expandable-table " aria-expanded="false">
                                <td class="text-center" ><?php echo $krit['kd_aspek']; ?></td>
                                <td class="text-justify" style="width: 350px">
                                  <i class="expandable-table-caret"></i>
                                 <?php echo $krit['uraian_aspek']; ?>
                                </td>
                                <td title="<?php echo $krit['uraian_jawaban1']; ?>" <?php 
                                 if ($krit['opsi5'] == "0"){echo "";} elseif ($krit['opsi3'] == "0.5"){echo "";} elseif ($krit['opsi1'] == "1"){echo "";} elseif ($krit['opsi4'] == "0.33"){echo "";} elseif ($krit['opsi2'] == "0.66"){echo "";} else {echo "hidden";}; ?> class="text-center align-middle"><?php 
                                if ($krit['jawaban1'] == "0"){echo "Tidak";} elseif ($krit['jawaban1'] == "0.5"){echo "Sebagian";} elseif ($krit['jawaban1'] == "1"){echo "Ya";} elseif ($krit['jawaban1'] == "0.33"){echo "Sebagian Kecil";} elseif ($krit['jawaban1'] == "0.66"){echo "Sebagian Besar";} else {echo "Y/T";}; ?> </td>
                                <td title="<?php echo $krit['dok_pendukung2']; ?>" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_bukti']; ?>" target="_blank"><?php echo $krit['link_bukti']; ?></a>
                                </td>
                                <td title="<?php echo $krit['catatan']; ?>" class="text-truncate align-middle" style="max-width: 75px;" style="width: 75px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_bukti2']; ?>" target="_blank"><?php echo $krit['link_bukti2']; ?></a>
                                </td> 
                                <td title="<?php echo $krit['catatan']; ?>" <?php 
                                 if ($krit['opsi5'] == "0"){echo "";} elseif ($krit['opsi3'] == "0.5"){echo "";} elseif ($krit['opsi1'] == "1"){echo "";} elseif ($krit['opsi4'] == "0.33"){echo "";} elseif ($krit['opsi2'] == "0.66"){echo "";} else {echo "hidden";}; ?> class="text-center align-middle"><?php 
                                if ($krit['jawaban2'] == "0"){echo "Tidak";} elseif ($krit['jawaban2'] == "0.5"){echo "Sebagian";} elseif ($krit['jawaban2'] == "1"){echo "Ya";} elseif ($krit['jawaban2'] == "0.33"){echo "Sebagian Kecil";} elseif ($krit['jawaban2'] == "0.66"){echo "Sebagian Besar";} else {echo "Y/T";}; ?> </td>
                                <td class="text-justify" style="width: 350px">
                                  <i class="expandable-table-caret"></i>
                                 <?php echo $krit['catatan_ev']; ?>
                                </td>
                              <td title="<?php echo $krit['dok_pendukung2']; ?>" class="text-truncate align-middle" style="max-width: 50px;" style="width: 50px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_buktiev']; ?>" target="_blank"><?php echo $krit['link_buktiev']; ?></a>
                                </td>
                               <td  class="text-center align-middle" style="width: 30px">
                                 <div <?php 
                              if ($krit['status_data'] == "1"){echo "";} elseif ($krit['status_data'] == "0"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($krit['status_data1'] == "0"){echo "";} elseif ($krit['status_data1'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($krit['perbaikan'] == "1" && $this->session->userdata('id_role') == "1"){echo "";} elseif ($krit['perbaikan'] == "0" && $this->session->userdata('id_role') == "1"){echo "Hidden";} else {echo "Hidden";}; ?> class= "btn btn-success btn-xs" data-toggle="modal" data-target="#EditData<?php echo $krit['id_ev']; ?>"><i class="fas fa-edit"></i></div></td>
                              
                              </tr>
                              
                            
                               <?php endforeach; ?>
                     
                           
                            </tbody>
                          </table>
                        </div>
                      </td>
                    </tr>


                           
                            </tbody>
                          </table>
                        </div>
                      </td>
                    </tr>



                    <?php foreach ($kom4 as $kom): ?>

                     <tr data-widget="expandable-table" aria-expanded="true">
                      <td class="text-center align-middle"><?php echo $kom['kd_komponen']; ?></td>
                      <td>
                        <i class="expandable-table-caret fas fa-caret-right fa-fw"></i>
                        <?php echo $kom['uraian_komponen']; ?>
                      </td>
                      <td class="text-center align-middle"><?php echo $kom['bobot']; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format((float)$kom['nilaik'],2,",","."); echo $format; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format((float)$kom['nilaikpersen'],2,",","."); echo $format; ?>%</td>
                     
                    </tr>

                  <?php endforeach; ?>

                    <tr class="expandable-body">
                      <td colspan="5">
                        <div class="p-0" style="display: none;">
                          <table class="table table-hover table-bordered">
                            <thead class="table-secondary">
                    <tr>
                      <th class="text-center align-middle" style="width: 50px" >Kode</th>
                      <th class="text-center align-middle" style="width: 950px">Subkomponen</th>
                      <th class="text-center align-middle" style="width: 50px" >Nilai Akhir PM</th>
                      <th class="text-center align-middle" style="width: 20px" >Link Bukti PM</th>
                      <th class="text-center align-middle" style="width: 50px" >Bobot</th>
                      <th class="text-center align-middle" style="width: 50px" colspan="2" >Keberadaan, Kualitas dan Pemanfaatan</th>
                      <th class="text-center align-middle" style="width: 50px" >Jwbn Antara</th>
                      <th class="text-center align-middle" style="width: 50px" >Nilai Akhir</th>
                      <th class="text-center align-middle" style="width: 50px" colspan="2" >Nilai Akuntabilitas Kinerja</th>
                      <th class="text-center align-middle" style="width: 20px" >Perbaikan</th>
                      <th class="text-center align-middle" style="width: 20px" >Aksi</th>
                      
                      
                      </tr>
                  </thead>
                            
                  <tbody>
                    
                    <?php foreach ($sub4ai as $subk): ?>

                    <tr data-widget="expandable-table" aria-expanded="false">
                      <td class="text-center align-middle"><?php echo $subk['kd_subkomponen']; ?></td>
                      <td class="text-justify">
                        <i class="expandable-table-caret fas fa-caret-right fa-fw"></i>
                        <?php echo $subk['uraian_subkomponen']; ?>
                      </td>
                      <td title="<?php echo $subk['uraian_jawaban0']; ?>" class="text-center align-middle"><?php 
                      if ($subk['jawaban0'] == "100"){echo "AA";} elseif ($subk['jawaban0'] == "90"){echo "A";} elseif ($subk['jawaban0'] == "80"){echo "BB";} elseif ($subk['jawaban0'] == "70"){echo "B";} elseif ($subk['jawaban0'] == "60"){echo "CC";} elseif ($subk['jawaban0'] == "50"){echo "C";} elseif ($subk['jawaban0'] == "30"){echo "D";} elseif ($subk['jawaban0'] == "0"){echo "E";} else {echo "";}; ?></td>
                      <td title="Terisi jika Jawaban Akhir A atau AA" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $subk['link_bukti0']; ?>" target="_blank"><?php echo $subk['link_bukti0']; ?></a>
                                </td>

                      <td class="text-center align-middle"><?php echo $subk['bobot2']; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['skorpersen'],2,",","."); echo $format; ?>%</td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['skor'],2,",","."); echo $format; ?></td>
                      <td title="<?php echo $subk['dok_pendukung']; ?>" class="text-center align-middle"><?php echo $subk['jawabanantara']; ?></td>
                      <td title="<?php echo $subk['catatan_ev0']; ?>" class="text-center align-middle"><?php 
                      if ($subk['jawaban0ev'] == "100"){echo "AA";} elseif ($subk['jawaban0ev'] == "90"){echo "A";} elseif ($subk['jawaban0ev'] == "80"){echo "BB";} elseif ($subk['jawaban0ev'] == "70"){echo "B";} elseif ($subk['jawaban0ev'] == "60"){echo "CC";} elseif ($subk['jawaban0ev'] == "50"){echo "C";} elseif ($subk['jawaban0ev'] == "30"){echo "D";} elseif ($subk['jawaban0ev'] == "0"){echo "E";} else {echo "";}; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format((float)$subk['nilai'],2,",","."); echo $format; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['nilaipersen'],2,",","."); echo $format; ?>%</td>
                      <td title="Terisi jika Jawaban Akhir A atau AA" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $subk['link_bukti0ev']; ?>" target="_blank"><?php echo $subk['link_bukti0ev']; ?></a>
                                </td>
                      <td class="text-center align-middle" style="width: 30px">
                                 <div <?php 
                              if ($subk['status_data'] == "1"){echo "";} elseif ($subk['status_data'] == "0"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($subk['status_data1'] == "0"){echo "";} elseif ($subk['status_data1'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($subk['perbaikan0'] == "1" && $this->session->userdata('id_role') == "1"){echo "";} elseif ($subk['perbaikan0'] == "0" && $this->session->userdata('id_role') == "1"){echo "Hidden";} else {echo "Hidden";}; ?> class= "btn btn-primary btn-xs" data-toggle="modal" data-target="#EditDataSub<?php echo $subk['id_ev0']; ?>"><i class="fas fa-edit"></i></div></td>
                     

                    </tr>

                      <?php endforeach; ?>

                    <tr class="expandable-body">
                      <td colspan="13">
                        <div class="p-0" style="display: none;">
                          <table class="table table-hover table-bordered">
                            <thead class="table-secondary">


                              

                    <tr>
                      <th class="text-center align-middle" style="width: 20px" >Kode</th>
                      <th class="text-center align-middle" style="width: 200px">Kriteria yang dinilai</th>
                      <th class="text-center align-middle" style="width: 50px" >Jawaban PM</th>
                      <th class="text-center align-middle" style="width: 100px" colspan="2">Link Bukti PM</th>
                      <th class="text-center align-middle" style="width: 50px" >Jawaban</th>
                      <th class="text-center align-middle" style="width: 200px">Catatan Evaluasi</th>
                      <th class="text-center align-middle" style="width: 100px" >Perbaikan</th>
                      <th class="text-center align-middle" style="width: 20px" >Aksi</th>
                      
                      
                  </thead>
                            <tbody>

                       
                              <?php foreach ($sub4a as $krit): ?>
                              
                              <tr data-widget="expandable-table " aria-expanded="false">
                                <td class="text-center" ><?php echo $krit['kd_aspek']; ?></td>
                                <td class="text-justify" style="width: 350px">
                                  <i class="expandable-table-caret"></i>
                                 <?php echo $krit['uraian_aspek']; ?>
                                </td>
                                <td title="<?php echo $krit['uraian_jawaban1']; ?>" <?php 
                                 if ($krit['opsi5'] == "0"){echo "";} elseif ($krit['opsi3'] == "0.5"){echo "";} elseif ($krit['opsi1'] == "1"){echo "";} elseif ($krit['opsi4'] == "0.33"){echo "";} elseif ($krit['opsi2'] == "0.66"){echo "";} else {echo "hidden";}; ?> class="text-center align-middle"><?php 
                                if ($krit['jawaban1'] == "0"){echo "Tidak";} elseif ($krit['jawaban1'] == "0.5"){echo "Sebagian";} elseif ($krit['jawaban1'] == "1"){echo "Ya";} elseif ($krit['jawaban1'] == "0.33"){echo "Sebagian Kecil";} elseif ($krit['jawaban1'] == "0.66"){echo "Sebagian Besar";} else {echo "Y/T";}; ?> </td>
                                <td title="<?php echo $krit['dok_pendukung2']; ?>" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_bukti']; ?>" target="_blank"><?php echo $krit['link_bukti']; ?></a>
                                </td>
                                <td title="<?php echo $krit['catatan']; ?>" class="text-truncate align-middle" style="max-width: 75px;" style="width: 75px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_bukti2']; ?>" target="_blank"><?php echo $krit['link_bukti2']; ?></a>
                                </td> 
                                <td title="<?php echo $krit['catatan']; ?>" <?php 
                                 if ($krit['opsi5'] == "0"){echo "";} elseif ($krit['opsi3'] == "0.5"){echo "";} elseif ($krit['opsi1'] == "1"){echo "";} elseif ($krit['opsi4'] == "0.33"){echo "";} elseif ($krit['opsi2'] == "0.66"){echo "";} else {echo "hidden";}; ?> class="text-center align-middle"><?php 
                                if ($krit['jawaban2'] == "0"){echo "Tidak";} elseif ($krit['jawaban2'] == "0.5"){echo "Sebagian";} elseif ($krit['jawaban2'] == "1"){echo "Ya";} elseif ($krit['jawaban2'] == "0.33"){echo "Sebagian Kecil";} elseif ($krit['jawaban2'] == "0.66"){echo "Sebagian Besar";} else {echo "Y/T";}; ?> </td>
                                <td class="text-justify" style="width: 350px">
                                  <i class="expandable-table-caret"></i>
                                 <?php echo $krit['catatan_ev']; ?>
                                </td>
                              <td title="<?php echo $krit['dok_pendukung2']; ?>" class="text-truncate align-middle" style="max-width: 50px;" style="width: 50px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_buktiev']; ?>" target="_blank"><?php echo $krit['link_buktiev']; ?></a>
                                </td>
                               <td  class="text-center align-middle" style="width: 30px">
                                 <div <?php 
                              if ($krit['status_data'] == "1"){echo "";} elseif ($krit['status_data'] == "0"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($krit['status_data1'] == "0"){echo "";} elseif ($krit['status_data1'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($krit['perbaikan'] == "1" && $this->session->userdata('id_role') == "1"){echo "";} elseif ($krit['perbaikan'] == "0" && $this->session->userdata('id_role') == "1"){echo "Hidden";} else {echo "Hidden";}; ?> class= "btn btn-success btn-xs" data-toggle="modal" data-target="#EditData<?php echo $krit['id_ev']; ?>"><i class="fas fa-edit"></i></div></td>
                              
                              </tr>
                              
                            
                               <?php endforeach; ?>
                     
                           
                            </tbody>
                          </table>
                        </div>
                      </td>
                    </tr>



                       <?php foreach ($sub4bi as $subk): ?>

                     <tr data-widget="expandable-table" aria-expanded="false">
                      <td class="text-center align-middle"><?php echo $subk['kd_subkomponen']; ?></td>
                      <td class="text-justify">
                        <i class="expandable-table-caret fas fa-caret-right fa-fw"></i>
                        <?php echo $subk['uraian_subkomponen']; ?>
                      </td>
                      <td title="<?php echo $subk['uraian_jawaban0']; ?>" class="text-center align-middle"><?php 
                      if ($subk['jawaban0'] == "100"){echo "AA";} elseif ($subk['jawaban0'] == "90"){echo "A";} elseif ($subk['jawaban0'] == "80"){echo "BB";} elseif ($subk['jawaban0'] == "70"){echo "B";} elseif ($subk['jawaban0'] == "60"){echo "CC";} elseif ($subk['jawaban0'] == "50"){echo "C";} elseif ($subk['jawaban0'] == "30"){echo "D";} elseif ($subk['jawaban0'] == "0"){echo "E";} else {echo "";}; ?></td>
                      <td title="Terisi jika Jawaban Akhir A atau AA" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $subk['link_bukti0']; ?>" target="_blank"><?php echo $subk['link_bukti0']; ?></a>
                                </td>

                      <td class="text-center align-middle"><?php echo $subk['bobot2']; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['skorpersen'],2,",","."); echo $format; ?>%</td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['skor'],2,",","."); echo $format; ?></td>
                      <td title="<?php echo $subk['dok_pendukung']; ?>" class="text-center align-middle"><?php echo $subk['jawabanantara']; ?></td>
                      <td title="<?php echo $subk['catatan_ev0']; ?>" class="text-center align-middle"><?php 
                      if ($subk['jawaban0ev'] == "100"){echo "AA";} elseif ($subk['jawaban0ev'] == "90"){echo "A";} elseif ($subk['jawaban0ev'] == "80"){echo "BB";} elseif ($subk['jawaban0ev'] == "70"){echo "B";} elseif ($subk['jawaban0ev'] == "60"){echo "CC";} elseif ($subk['jawaban0ev'] == "50"){echo "C";} elseif ($subk['jawaban0ev'] == "30"){echo "D";} elseif ($subk['jawaban0ev'] == "0"){echo "E";} else {echo "";}; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format((float)$subk['nilai'],2,",","."); echo $format; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['nilaipersen'],2,",","."); echo $format; ?>%</td>
                      <td title="Terisi jika Jawaban Akhir A atau AA" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $subk['link_bukti0ev']; ?>" target="_blank"><?php echo $subk['link_bukti0ev']; ?></a>
                                </td>
                      <td class="text-center align-middle" style="width: 30px">
                                 <div <?php 
                              if ($subk['status_data'] == "1"){echo "";} elseif ($subk['status_data'] == "0"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($subk['status_data1'] == "0"){echo "";} elseif ($subk['status_data1'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($subk['perbaikan0'] == "1" && $this->session->userdata('id_role') == "1"){echo "";} elseif ($subk['perbaikan0'] == "0" && $this->session->userdata('id_role') == "1"){echo "Hidden";} else {echo "Hidden";}; ?> class= "btn btn-primary btn-xs" data-toggle="modal" data-target="#EditDataSub<?php echo $subk['id_ev0']; ?>"><i class="fas fa-edit"></i></div></td>
                     

                    </tr>

                      <?php endforeach; ?>

                    <tr class="expandable-body">
                      <td colspan="13">
                        <div class="p-0" style="display: none;">
                          <table class="table table-hover table-bordered">
                            <thead class="table-secondary">


                              

                    <tr>
                      <th class="text-center align-middle" style="width: 20px" >Kode</th>
                      <th class="text-center align-middle" style="width: 200px">Kriteria yang dinilai</th>
                      <th class="text-center align-middle" style="width: 50px" >Jawaban PM</th>
                      <th class="text-center align-middle" style="width: 100px" colspan="2">Link Bukti PM</th>
                      <th class="text-center align-middle" style="width: 50px" >Jawaban</th>
                      <th class="text-center align-middle" style="width: 200px">Catatan Evaluasi</th>
                      <th class="text-center align-middle" style="width: 100px" >Perbaikan</th>
                      <th class="text-center align-middle" style="width: 20px" >Aksi</th>
                      
                      
                  </thead>
                            <tbody>

                       
                              <?php foreach ($sub4b as $krit): ?>
                              
                              <tr data-widget="expandable-table " aria-expanded="false">
                                <td class="text-center" ><?php echo $krit['kd_aspek']; ?></td>
                                <td class="text-justify" style="width: 350px">
                                  <i class="expandable-table-caret"></i>
                                 <?php echo $krit['uraian_aspek']; ?>
                                </td>
                                <td title="<?php echo $krit['uraian_jawaban1']; ?>" <?php 
                                 if ($krit['opsi5'] == "0"){echo "";} elseif ($krit['opsi3'] == "0.5"){echo "";} elseif ($krit['opsi1'] == "1"){echo "";} elseif ($krit['opsi4'] == "0.33"){echo "";} elseif ($krit['opsi2'] == "0.66"){echo "";} else {echo "hidden";}; ?> class="text-center align-middle"><?php 
                                if ($krit['jawaban1'] == "0"){echo "Tidak";} elseif ($krit['jawaban1'] == "0.5"){echo "Sebagian";} elseif ($krit['jawaban1'] == "1"){echo "Ya";} elseif ($krit['jawaban1'] == "0.33"){echo "Sebagian Kecil";} elseif ($krit['jawaban1'] == "0.66"){echo "Sebagian Besar";} else {echo "Y/T";}; ?> </td>
                                <td title="<?php echo $krit['dok_pendukung2']; ?>" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_bukti']; ?>" target="_blank"><?php echo $krit['link_bukti']; ?></a>
                                </td>
                                <td title="<?php echo $krit['catatan']; ?>" class="text-truncate align-middle" style="max-width: 75px;" style="width: 75px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_bukti2']; ?>" target="_blank"><?php echo $krit['link_bukti2']; ?></a>
                                </td> 
                                <td title="<?php echo $krit['catatan']; ?>" <?php 
                                 if ($krit['opsi5'] == "0"){echo "";} elseif ($krit['opsi3'] == "0.5"){echo "";} elseif ($krit['opsi1'] == "1"){echo "";} elseif ($krit['opsi4'] == "0.33"){echo "";} elseif ($krit['opsi2'] == "0.66"){echo "";} else {echo "hidden";}; ?> class="text-center align-middle"><?php 
                                if ($krit['jawaban2'] == "0"){echo "Tidak";} elseif ($krit['jawaban2'] == "0.5"){echo "Sebagian";} elseif ($krit['jawaban2'] == "1"){echo "Ya";} elseif ($krit['jawaban2'] == "0.33"){echo "Sebagian Kecil";} elseif ($krit['jawaban2'] == "0.66"){echo "Sebagian Besar";} else {echo "Y/T";}; ?> </td>
                                <td class="text-justify" style="width: 350px">
                                  <i class="expandable-table-caret"></i>
                                 <?php echo $krit['catatan_ev']; ?>
                                </td>
                              <td title="<?php echo $krit['dok_pendukung2']; ?>" class="text-truncate align-middle" style="max-width: 50px;" style="width: 50px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_buktiev']; ?>" target="_blank"><?php echo $krit['link_buktiev']; ?></a>
                                </td>
                               <td  class="text-center align-middle" style="width: 30px">
                                 <div <?php 
                              if ($krit['status_data'] == "1"){echo "";} elseif ($krit['status_data'] == "0"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($krit['status_data1'] == "0"){echo "";} elseif ($krit['status_data1'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($krit['perbaikan'] == "1" && $this->session->userdata('id_role') == "1"){echo "";} elseif ($krit['perbaikan'] == "0" && $this->session->userdata('id_role') == "1"){echo "Hidden";} else {echo "Hidden";}; ?> class= "btn btn-success btn-xs" data-toggle="modal" data-target="#EditData<?php echo $krit['id_ev']; ?>"><i class="fas fa-edit"></i></div></td>
                              
                              </tr>
                              
                            
                               <?php endforeach; ?>
                     
                           
                            </tbody>
                          </table>
                        </div>
                      </td>
                    </tr>
                              
                      
                    <?php foreach ($sub4ci as $subk): ?>

                     <tr data-widget="expandable-table" aria-expanded="false">
                      <td class="text-center align-middle"><?php echo $subk['kd_subkomponen']; ?></td>
                      <td class="text-justify">
                        <i class="expandable-table-caret fas fa-caret-right fa-fw"></i>
                        <?php echo $subk['uraian_subkomponen']; ?>
                      </td>
                      <td title="<?php echo $subk['uraian_jawaban0']; ?>" class="text-center align-middle"><?php 
                      if ($subk['jawaban0'] == "100"){echo "AA";} elseif ($subk['jawaban0'] == "90"){echo "A";} elseif ($subk['jawaban0'] == "80"){echo "BB";} elseif ($subk['jawaban0'] == "70"){echo "B";} elseif ($subk['jawaban0'] == "60"){echo "CC";} elseif ($subk['jawaban0'] == "50"){echo "C";} elseif ($subk['jawaban0'] == "30"){echo "D";} elseif ($subk['jawaban0'] == "0"){echo "E";} else {echo "";}; ?></td>
                      <td title="Terisi jika Jawaban Akhir A atau AA" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $subk['link_bukti0']; ?>" target="_blank"><?php echo $subk['link_bukti0']; ?></a>
                                </td>

                      <td class="text-center align-middle"><?php echo $subk['bobot2']; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['skorpersen'],2,",","."); echo $format; ?>%</td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['skor'],2,",","."); echo $format; ?></td>
                      <td title="<?php echo $subk['dok_pendukung']; ?>" class="text-center align-middle"><?php echo $subk['jawabanantara']; ?></td>
                      <td title="<?php echo $subk['catatan_ev0']; ?>" class="text-center align-middle"><?php 
                      if ($subk['jawaban0ev'] == "100"){echo "AA";} elseif ($subk['jawaban0ev'] == "90"){echo "A";} elseif ($subk['jawaban0ev'] == "80"){echo "BB";} elseif ($subk['jawaban0ev'] == "70"){echo "B";} elseif ($subk['jawaban0ev'] == "60"){echo "CC";} elseif ($subk['jawaban0ev'] == "50"){echo "C";} elseif ($subk['jawaban0ev'] == "30"){echo "D";} elseif ($subk['jawaban0ev'] == "0"){echo "E";} else {echo "";}; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format((float)$subk['nilai'],2,",","."); echo $format; ?></td>
                      <td class="text-center align-middle"><?php $format = number_format($subk['nilaipersen'],2,",","."); echo $format; ?>%</td>
                      <td title="Terisi jika Jawaban Akhir A atau AA" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $subk['link_bukti0ev']; ?>" target="_blank"><?php echo $subk['link_bukti0ev']; ?></a>
                                </td>
                      <td class="text-center align-middle" style="width: 30px">
                                 <div <?php 
                              if ($subk['status_data'] == "1"){echo "";} elseif ($subk['status_data'] == "0"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($subk['status_data1'] == "0"){echo "";} elseif ($subk['status_data1'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($subk['perbaikan0'] == "1" && $this->session->userdata('id_role') == "1"){echo "";} elseif ($subk['perbaikan0'] == "0" && $this->session->userdata('id_role') == "1"){echo "Hidden";} else {echo "Hidden";}; ?> class= "btn btn-primary btn-xs" data-toggle="modal" data-target="#EditDataSub<?php echo $subk['id_ev0']; ?>"><i class="fas fa-edit"></i></div></td>
                     

                    </tr>

                      <?php endforeach; ?>

                    <tr class="expandable-body">
                      <td colspan="13">
                        <div class="p-0" style="display: none;">
                          <table class="table table-hover table-bordered">
                            <thead class="table-secondary">


                              

                    <tr>
                      <th class="text-center align-middle" style="width: 20px" >Kode</th>
                      <th class="text-center align-middle" style="width: 200px">Kriteria yang dinilai</th>
                      <th class="text-center align-middle" style="width: 50px" >Jawaban PM</th>
                      <th class="text-center align-middle" style="width: 100px" colspan="2">Link Bukti PM</th>
                      <th class="text-center align-middle" style="width: 50px" >Jawaban</th>
                      <th class="text-center align-middle" style="width: 200px">Catatan Evaluasi</th>
                      <th class="text-center align-middle" style="width: 100px" >Perbaikan</th>
                      <th class="text-center align-middle" style="width: 20px" >Aksi</th>
                      
                      
                  </thead>
                            <tbody>

                       
                              <?php foreach ($sub4c as $krit): ?>
                              
                              <tr data-widget="expandable-table " aria-expanded="false">
                                <td class="text-center" ><?php echo $krit['kd_aspek']; ?></td>
                                <td class="text-justify" style="width: 350px">
                                  <i class="expandable-table-caret"></i>
                                 <?php echo $krit['uraian_aspek']; ?>
                                </td>
                                <td title="<?php echo $krit['uraian_jawaban1']; ?>" <?php 
                                 if ($krit['opsi5'] == "0"){echo "";} elseif ($krit['opsi3'] == "0.5"){echo "";} elseif ($krit['opsi1'] == "1"){echo "";} elseif ($krit['opsi4'] == "0.33"){echo "";} elseif ($krit['opsi2'] == "0.66"){echo "";} else {echo "hidden";}; ?> class="text-center align-middle"><?php 
                                if ($krit['jawaban1'] == "0"){echo "Tidak";} elseif ($krit['jawaban1'] == "0.5"){echo "Sebagian";} elseif ($krit['jawaban1'] == "1"){echo "Ya";} elseif ($krit['jawaban1'] == "0.33"){echo "Sebagian Kecil";} elseif ($krit['jawaban1'] == "0.66"){echo "Sebagian Besar";} else {echo "Y/T";}; ?> </td>
                                <td title="<?php echo $krit['dok_pendukung2']; ?>" class="text-truncate align-middle" style="max-width: 100px;" style="width: 100px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_bukti']; ?>" target="_blank"><?php echo $krit['link_bukti']; ?></a>
                                </td>
                                <td title="<?php echo $krit['catatan']; ?>" class="text-truncate align-middle" style="max-width: 75px;" style="width: 75px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_bukti2']; ?>" target="_blank"><?php echo $krit['link_bukti2']; ?></a>
                                </td> 
                                <td title="<?php echo $krit['catatan']; ?>" <?php 
                                 if ($krit['opsi5'] == "0"){echo "";} elseif ($krit['opsi3'] == "0.5"){echo "";} elseif ($krit['opsi1'] == "1"){echo "";} elseif ($krit['opsi4'] == "0.33"){echo "";} elseif ($krit['opsi2'] == "0.66"){echo "";} else {echo "hidden";}; ?> class="text-center align-middle"><?php 
                                if ($krit['jawaban2'] == "0"){echo "Tidak";} elseif ($krit['jawaban2'] == "0.5"){echo "Sebagian";} elseif ($krit['jawaban2'] == "1"){echo "Ya";} elseif ($krit['jawaban2'] == "0.33"){echo "Sebagian Kecil";} elseif ($krit['jawaban2'] == "0.66"){echo "Sebagian Besar";} else {echo "Y/T";}; ?> </td>
                                <td class="text-justify" style="width: 350px">
                                  <i class="expandable-table-caret"></i>
                                 <?php echo $krit['catatan_ev']; ?>
                                </td>
                              <td title="<?php echo $krit['dok_pendukung2']; ?>" class="text-truncate align-middle" style="max-width: 50px;" style="width: 50px">
                                  <i class="expandable-table-caret "></i>
                                  <a href="<?php echo $krit['link_buktiev']; ?>" target="_blank"><?php echo $krit['link_buktiev']; ?></a>
                                </td>
                               <td  class="text-center align-middle" style="width: 30px">
                                 <div <?php 
                              if ($krit['status_data'] == "1"){echo "";} elseif ($krit['status_data'] == "0"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($krit['status_data1'] == "0"){echo "";} elseif ($krit['status_data1'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> <?php 
                              if ($krit['perbaikan'] == "1" && $this->session->userdata('id_role') == "1"){echo "";} elseif ($krit['perbaikan'] == "0" && $this->session->userdata('id_role') == "1"){echo "Hidden";} else {echo "Hidden";}; ?> class= "btn btn-success btn-xs" data-toggle="modal" data-target="#EditData<?php echo $krit['id_ev']; ?>"><i class="fas fa-edit"></i></div></td>
                              
                              </tr>
                              
                            
                               <?php endforeach; ?>
                     
                           
                            </tbody>
                          </table>
                        </div>
                      </td>
                    </tr>


                            </tbody>
                          </table>
                        </div>
                      </td>
                    </tr>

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
                      
                      <td <?php if($this->session->userdata('id_unit') == ""){echo "hidden";}else{echo "";}; ?> class="text-center align-middle"><?php $format = number_format((float)$sumk['sumnilaik'],2,",","."); if ($format == 0){echo "D";} elseif ($format > 0 && $format <= 30){echo "D";} elseif ($format > 30 && $format <= 50){echo "C";} elseif ($format >= '50,01' && $format <= '60,00'){echo "CC";} elseif ($format >= '60,01' && $format <= '70,00'){echo "B";}elseif ($format >= '70,01' && $format <= '80,00'){echo "BB";} elseif ($format >= '80,01' && $format <= '90,00'){echo "A";} elseif ($format >= '90,01' && $format <= 100){echo "AA";} else {echo "";}; ?></td>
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



<!-- Modal Edit -->
<?php $no = 0; 
foreach ($evaluasi as $ev) : ?>
<div class="modal fade" id="EditData<?php echo $ev['id_ev']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Penilaian Kriteria</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">

        <?php echo form_open_multipart('ev/update_data'); ?>
       
           
          <input type="hidden" name="id_ev" value="<?php echo $ev['id_ev']; ?>">

          <div class="row">
          <div class="form-group col-md-6">
            <label>Kriteria yang Dinilai</label>
            <textarea readonly type="text" rows="8" name="uraian_aspek" class="form-control text-justify"><?php echo $ev['uraian_aspek']; ?></textarea>
      </div>
      <div class="form-group col-md-6">
            <label>Daftar Evidance</label>
            <textarea  title="<?php echo $ev['catatan']; ?>" readonly type="text" rows="8" name="dok_pendukung2" class="form-control text-justify"><?php echo $ev['dok_pendukung2']; ?></textarea>
          </div>
          
          </div>
          <div class="row"> 
            
            <div class="form-group col-md-3">
            <label for="inputState">Jawaban PM</label>
            <input readonly type="text" name="jawaban1" class="form-control" value="<?php 
              if ($ev['jawaban1'] == "0"){echo "Tidak";} elseif ($ev['jawaban1'] == "0.5"){echo "Sebagian";} elseif ($ev['jawaban1'] == "1"){echo "Ya";} elseif ($ev['jawaban1'] == "0.33"){echo "Sebagian Kecil";} elseif ($ev['jawaban1'] == "0.66"){echo "Sebagian Besar";} else {echo "Y/T";}; ?>">
           
          </div>

          <div  class="form-group col-md-3">
            <label for="inputState">Jawaban</label>
            <select readonly id="inputState" name="jawaban2" class="form-control" value="Y/T">
            <option hidden="true" value="<?php 
              if ($ev['opsi5'] == "0"){echo $ev['jawaban2'];} elseif ($ev['opsi3'] == "0.5"){echo $ev['jawaban2'];} elseif ($ev['opsi1'] == "1"){echo $ev['jawaban2'];} elseif ($ev['opsi4'] == "0.33"){echo $ev['jawaban2'];} elseif ($ev['opsi2'] == "0.66"){echo $ev['jawaban2'];} else {echo "";}; ?>"><?php 
              if ($ev['jawaban2'] == "0"){echo "Tidak";} elseif ($ev['jawaban2'] == "0.5"){echo "Sebagian";} elseif ($ev['jawaban2'] == "1"){echo "Ya";} elseif ($ev['jawaban2'] == "0.33"){echo "Sebagian Kecil";} elseif ($ev['jawaban2'] == "0.66"){echo "Sebagian Besar";} else {echo "Y/T";}; ?></option>
            </select>
          </div>  

          <div hidden class="form-group col-md-3">
            <label for="perbaikan">Perlu Perbaikan?</label>
            <select id="perbaikan" name="perbaikan" class="form-control" value="<?php echo $ev['perbaikan']; ?>">
            <option hidden="true" value="<?php echo $ev['perbaikan']; ?>"><?php 
                      if ($ev['perbaikan'] == "1"){echo "Ya";} elseif ($ev['perbaikan'] == "0"){echo "Tidak";} else {echo "";}; ?></option>
            <option value="0">Tidak</option>
            <option value="1">Ya</option>
            </select>
          </div>
          <div class="form-group col-md-6">
            <label>Perbaikan Bukti</label>
            <input title="Diisi dengan dokumen yang lebih sesuai" type="text" id="link_buktiev" name="link_buktiev" class="form-control" value="<?php echo $ev['link_buktiev']; ?>" placeholder="Diisi dengan dokumen yang lebih sesuai">
          </div>

          </div>
          <div class="row"> 
            <div class="form-group col-md-6">
            <label>Penjelasan Jawaban PM</label>
            <textarea readonly id="uraian_jawaban1" type="text" rows="7" name="uraian_jawaban1" class="form-control text-justify"><?php echo $ev['uraian_jawaban1']; ?></textarea>
          </div>
          <div class="form-group col-md-6">
            <label>Catatan Evaluasi</label>
            <textarea readonly type="text" rows="7" name="catatan_ev" class="form-control text-justify"><?php echo $ev['catatan_ev']; ?></textarea>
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



<!-- Modal Edit Sub -->
<?php $no = 0; 
foreach ($evaluasi0 as $ev) : ?>
<div class="modal fade" id="EditDataSub<?php echo $ev['id_ev0']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Penilaian Akhir Setelah Penambahan</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body" id="formsub">

        <?php echo form_open_multipart('ev/update_data2', array('id' => 'my_id')); ?>
       
           
          <input type="hidden" name="id_ev0" value="<?php echo $ev['id_ev0']; ?>">

          <div class="row">
          <div class="form-group col-md-6">
            <label>Subkomponen yang Dinilai</label>
            <textarea readonly type="text" rows="8" name="uraian_subkomponen" class="form-control text-justify"><?php echo $ev['uraian_subkomponen']; ?></textarea>
      </div>
      <div class="form-group col-md-6">
            <label>Dokumen yang Harus Disediakan</label>
            <textarea readonly type="text" rows="8" name="dok_pendukung" class="form-control text-justify"><?php echo $ev['dok_pendukung']; ?></textarea>
          </div>
          
          </div>
          <div class="row"> 
            

            <div class="form-group col-md-3">
            <label for="inputState">Jawaban Akhir PM</label>
            <input readonly type="text" name="jawaban0" class="form-control" value="<?php 
                      if ($ev['jawaban0'] == "100"){echo "AA";} elseif ($ev['jawaban0'] == "90"){echo "A";} elseif ($ev['jawaban0'] == "80"){echo "BB";} elseif ($ev['jawaban0'] == "70"){echo "B";} elseif ($ev['jawaban0'] == "60"){echo "CC";} elseif ($ev['jawaban0'] == "50"){echo "C";} elseif ($ev['jawaban0'] == "30"){echo "D";} elseif ($ev['jawaban0'] == "0"){echo "E";} else {echo "";}; ?>">
           
          </div>

            <div class="form-group col-md-3">
            <label for="inputState">Jawaban Antara</label>
            <input readonly type="text" name="jawabanantara" class="form-control" value="<?php echo $ev['jawabanantara']; ?>">
          </div>  

          <div class="form-group col-md-3">
            <label for="jawaban0ev">Jawaban Akhir</label>
            <select readonly id="jawaban0ev" name="jawaban0ev" class="form-control" value="<?php echo $ev['jawaban0ev']; ?>">
            <option hidden="true" value="<?php  if ($ev['jawaban0ev'] != ""){echo $ev['jawaban0ev'];} else {echo "";}; ?>"><?php 
                      if ($ev['jawaban0ev'] == "100"){echo "AA";} elseif ($ev['jawaban0ev'] == "90"){echo "A";} elseif ($ev['jawaban0ev'] == "80"){echo "BB";} elseif ($ev['jawaban0ev'] == "70"){echo "B";} elseif ($ev['jawaban0ev'] == "60"){echo "CC";} elseif ($ev['jawaban0ev'] == "50"){echo "C";} elseif ($ev['jawaban0ev'] == "30"){echo "D";} elseif ($ev['jawaban0ev'] == "0"){echo "E";} else {echo "";}; ?></option>
            </select>
          </div>  


          <div hidden class="form-group col-md-3">
            <label for="perbaikan0">Perlu Perbaikan?</label>
            <select id="perbaikan0" name="perbaikan0" class="form-control" value="<?php echo $ev['perbaikan0']; ?>">
            <option hidden="true" value="<?php echo $ev['perbaikan0']; ?>"><?php 
                      if ($ev['perbaikan0'] == "1"){echo "Ya";} elseif ($ev['perbaikan0'] == "0"){echo "Tidak";} else {echo "";}; ?></option>
            <option value="0">Tidak</option>
            <option value="1">Ya</option>
            </select>
          </div>
          <div class="form-group col-md-3">
            <label>Perbaikan Bukti</label>
            <input title="Diisi dengan dokumen yang lebih sesuai" type="text" id="link_bukti0ev" name="link_bukti0ev" class="form-control" value="<?php echo $ev['link_bukti0ev']; ?>">
          </div>


          
          </div>
          <div class="row"> 
          <div class="form-group col-md-6">
            <label>Penjelasan Jawaban PM</label>
            <textarea readonly id="uraian_jawaban0" title="Wajib diisi jika Jawaban Akhir A atau AA" type="text" rows="7" name="uraian_jawaban0" class="form-control text-justify" placeholder="Wajib diisi jika Jawaban Akhir A atau AA"><?php echo $ev['uraian_jawaban0']; ?></textarea>
          </div>
          <div class="form-group col-md-6">
            <label>Catatan Evaluasi</label>
            <textarea readonly id="catatan_ev0" type="text" rows="7" name="catatan_ev0" class="form-control text-justify" ><?php echo $ev['catatan_ev0']; ?></textarea>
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




