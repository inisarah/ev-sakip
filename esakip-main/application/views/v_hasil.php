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
            <h1>Ikhtisar Hasil</h1>
          </div>
          <div class="col-sm-7 col-5">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Ikhtisar Hasil</li>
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
                    </div>
              </div>
              <!-- /.card-header -->

              
              <div class="card-body table-responsive">

                <div class="dataTables_wrapper dt-bootstrap4">
                  <div class="row">
                    <div class="row col-md-12" >
               
                  <tbody>
                    
                    

                      
                    <tr>
                     	
                    	<td >

              <div class="card-body p-0">
                
                <table class="table table-hover">
                  <thead class="thead-dark">
                    <tr>
                      <th class="text-center align-middle" style="width: 50px" >Kode</th>
                      <th class="text-center align-middle" style="width: 950px" >Komponen yang dinilai</th>
                      <th class="text-center align-middle" style="width: 50px" >Bobot</th>
                      <th class="text-center align-middle" style="width: 50px">Skor PM</th>
                      <th class="text-center align-middle" style="width: 50px" >Skor Evaluasi</th>
                      
                  </thead>
                  <tbody>
                     <?php
                     foreach ($mandiri as $pm): ?>
                 <?php endforeach; ?>
                  <?php
                     foreach ($evaluasi2 as $ev): ?>
                 <?php endforeach; ?>
                 <?php 
               ?>
                    <tr data-widget="expandable-table" aria-expanded="false">
                      <td class="text-center align-middle"> I </td>
                      <td>
                        <i class="expandable-table-caret"></i>
                        INFRASTRUKTUR MANAJEMEN RISIKO
                      </td>
                      <td class="text-center align-middle"> <?php echo $bobot1; ?></td>
                      <td <?php if($this->session->userdata('id_unit') == ""){echo "hidden";}else{echo "";}; ?> class="text-center align-middle"><?php $format = number_format($sum1,2,",","."); if ($pm['status_data1'] == "0"){echo $format;} elseif ($pm['status_data1'] == "1"){echo $format;} else {echo "";}; ?></td>
                      <td <?php if($this->session->userdata('id_unit') == ""){echo "hidden";}else{echo "";}; ?> class="text-center align-middle"><?php $format = number_format($sum1ev,2,",","."); if ($ev['status_data2'] == "0"){echo $format;} elseif ($ev['status_data2'] == "1"){echo $format;} else {echo "";}; ?></td>
                    </tr>
                    
                    <tr data-widget="expandable-table" aria-expanded="false">
                      <td class="text-center align-middle"> II </td>
                      <td>
                        <i class="expandable-table-caret fas fa-caret-right fa-fw"></i>
                        PROSES MANAJEMEN RISIKO
                      </td>
                      <td class="text-center align-middle"><?php echo $bobot2; ?></td>
                      <td <?php if($this->session->userdata('id_unit') == ""){echo "hidden";}else{echo "";}; ?> class="text-center align-middle"><?php $format = number_format($sum2,2,",","."); if ($pm['status_data1'] == "0"){echo $format;} elseif ($pm['status_data1'] == "1"){echo $format;} else {echo "";}; ?></td>
                      <td <?php if($this->session->userdata('id_unit') == ""){echo "hidden";}else{echo "";}; ?> class="text-center align-middle"><?php $format = number_format($sum2ev,2,",","."); if ($ev['status_data2'] == "0"){echo $format;} elseif ($ev['status_data2'] == "1"){echo $format;} else {echo "";}; ?></td>
                    </tr>
                    <tr class="expandable-body">
                      <td colspan="5">
                        <div class="p-0" style="display: none;">
                          <table class="table table-hover">
                            <thead class="table-secondary">
                    <tr>
                      <th class="text-center align-middle" style="width: 50px" >Kode</th>
                      <th class="text-center align-middle" style="width: 950px" >Subkomponen yang dinilai</th>
                      <th class="text-center align-middle" style="width: 50px" >Bobot</th>
                      <th class="text-center align-middle" style="width: 50px" >Skor PM</th>
                      <th class="text-center align-middle" style="width: 50px" >Skor Evaluasi</th>
                      
                  </thead>
                            <tbody>

                        <?php  foreach ($bobot2a as $bot2a): ?>
                              
                              
                              <tr data-widget="expandable-table">
                                
                                <td class="text-center"> <?php  echo $bot2a['kd_subkomponen']; ?> </td>

                                <td>
                                  <i class="expandable-table-caret"></i>
                                  <?php  echo $bot2a['uraian_subkomponen']; ?>
                                </td> 

                               
                                <td class="text-center align-middle"><?php echo $bot2a['bobot2a']; ?></td>
                                 
                                <td class="text-center align-middle"><?php $format = number_format($bot2a['skor_pm2a'],2,",","."); if ($pm['status_data1'] == "0"){echo $format;} elseif ($pm['status_data1'] == "1"){echo $format;} else {echo "";}; ?></td>
                                <td class="text-center align-middle"><?php $format = number_format($bot2a['skor_ev2a'],2,",","."); if ($ev['status_data2'] == "0"){echo $format;} elseif ($ev['status_data2'] == "1"){echo $format;} else {echo "";}; ?></td>
                              </tr>
                           
                              <?php  endforeach; ?>
                     
                           
                            </tbody>
                          </table>
                        </div>
                      </td>
                    </tr>
                    <tr data-widget="expandable-table" aria-expanded="false">
                      <td class="text-center align-middle"> III </td>
                      <td>
                        <i class="expandable-table-caret"></i>
                        HASIL
                      </td>
                      <td class="text-center align-middle"><?php echo $bobot3; ?></td>
                      <td <?php if($this->session->userdata('id_unit') == ""){echo "hidden";}else{echo "";}; ?> class="text-center align-middle"><?php $format = number_format($sum3,2,",","."); if ($pm['status_data1'] == "0"){echo $format;} elseif ($pm['status_data1'] == "1"){echo $format;} else {echo "";}; ?></td>
                      <td <?php if($this->session->userdata('id_unit') == ""){echo "hidden";}else{echo "";}; ?> class="text-center align-middle"><?php $format = number_format($sum3ev,2,",","."); if ($ev['status_data2'] == "0"){echo $format;} elseif ($ev['status_data2'] == "1"){echo $format;} else {echo "";}; ?></td>
                    </tr>

                    <tr class="table-secondary" data-widget="expandable-table" aria-expanded="false">
                      <td colspan="2">
                        <i class="expandable-table-caret "></i>
                        NILAI HASIL PENERAPAN MANAJEMEN RISIKO
                      </td>
                      <td class="text-center align-middle"><?php echo $bobotall; ?></td>
                      <td <?php if($this->session->userdata('id_unit') == ""){echo "hidden";}else{echo "";}; ?> class="text-center align-middle"><?php $format = number_format($sum4,2,",","."); if ($pm['status_data1'] == "0"){echo $format;} elseif ($pm['status_data1'] == "1"){echo $format;} else {echo "";}; ?></td>
                      <td <?php if($this->session->userdata('id_unit') == ""){echo "hidden";}else{echo "";}; ?> class="text-center align-middle"><?php $format = number_format($sum4ev,2,",","."); if ($ev['status_data2'] == "0"){echo $format;} elseif ($ev['status_data2'] == "1"){echo $format;} else {echo "";}; ?></td>
                    </tr>
                    <tr class="table" data-widget="expandable-table" aria-expanded="false">
                      <td colspan="3">
                        <i class="expandable-table-caret "></i>
                        PREDIKAT
                      </td>
                      
                      <td <?php if($this->session->userdata('id_unit') == ""){echo "hidden";}else{echo "";}; ?> class="text-center align-middle"><?php $format = number_format($sum4,2,",","."); if ($format >= 1 && $format <= 50){echo "Sangat Kurang";} elseif ($format >= 51 && $format <= 60){echo "Kurang";} elseif ($format >= 61 && $format <= 75){echo "Cukup";} elseif ($format >= 76 && $format <= 90){echo "Baik";} elseif ($format >= 91 && $format <= 100){echo "Sangat Baik";} elseif ($format == 0){echo "";} else {echo "";}; ?></td>
                      <td <?php if($this->session->userdata('id_unit') == ""){echo "hidden";}else{echo "";}; ?> class="text-center align-middle"><?php $format = number_format($sum4ev,2,",","."); if ($format >= 1 && $format <= 50){echo "Sangat Kurang";} elseif ($format >= 51 && $format <= 60){echo "Kurang";} elseif ($format >= 61 && $format <= 75){echo "Cukup";} elseif ($format >= 76 && $format <= 90){echo "Baik";} elseif ($format >= 91 && $format <= 100){echo "Sangat Baik";} elseif ($format == 0){echo "";} else {echo "";}; ?></td>
                    </tr>

                    
                  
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




</body>
</html>




