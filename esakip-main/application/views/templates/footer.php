
<footer class="main-footer">
    <strong>Copyright &copy; 2023 <a href="https://www.bpkp.go.id/inspektorat.bpkp" target="_blank">Inspektorat BPKP</a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b>Version</b> 1.0.1
    </div>
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
     <?php echo form_open_multipart('pilih/pilih'); ?>
                <ul class="nav nav-pills ml-1 p-3">
                  <li class="nav-item">
            <label for="inputState">Unit Kerja</label>
            <select <?php if ($this->session->userdata('id_role') != "1" && $this->session->userdata('id_role') != "5"){echo "hidden";}else{echo "";}; ?> id="inputState" name="id_unit" class="form-control" value="">
               
                <option hidden="true" value="<?php 
              if ($this->session->userdata('id_role') != "1" && $this->session->userdata('id_role') != "5"){echo $unt['id_unit'];}else{echo $this->session->userdata('id_unit');}; ?>"><?php 
              if ($this->session->userdata('id_role') != "1" && $this->session->userdata('id_role') != "5"){echo $unt['nm_unit'];}else{echo $this->session->userdata('nm_user');}; ?></option>

            <option value="<?php 
              if ($this->session->userdata('id_role') != "1" && $this->session->userdata('id_role') != "5"){echo $unt['id_unit'];}else{echo $this->session->userdata('id_unit');}; ?>"><?php 
              if ($this->session->userdata('id_role') != "1" && $this->session->userdata('id_role') != "5"){echo $unt['nm_unit'];}else{echo $this->session->userdata('nm_user');}; ?></option>
            
            </select>
            

            <select <?php if ($this->session->userdata('id_role') != "1" && $this->session->userdata('id_role') != "5"){echo "";}else{echo "hidden";}; ?> id="inputState" name="id_unit" class="form-control" value="">
               <?php foreach ($unit4 as $unt4) : ?>
                <option hidden="true" value="<?php 
              if ($this->session->userdata('id_role') != "1" && $this->session->userdata('id_role') != "5"){echo $this->session->userdata('id_unit');}else{echo $this->session->userdata('id_unit');}; ?>"><?php 
              if ($this->session->userdata('id_role') != "1" && $this->session->userdata('id_role') != "5"){echo $unt4['nm_unit'];}else{echo $this->session->userdata('nm_user');}; ?></option>
              <?php endforeach; ?>
              <?php foreach ($unit2 as $unt2) : ?>
            <option value="<?php 
              if ($this->session->userdata('id_role') != "1" && $this->session->userdata('id_role') != "5"){echo $unt2['id_unit'];}else{echo $this->session->userdata('id_unit');}; ?>"><?php 
              if ($this->session->userdata('id_role') != "1" && $this->session->userdata('id_role') != "5"){echo $unt2['nm_unit'];}else{echo $this->session->userdata('nm_user');}; ?></option>
             <?php endforeach; ?>
            </select>

                     

            
            <!-- <label for="inputState">Periode</label>
            <select id="inputState" name="periode" class="form-control" value="">
                <option hidden="true" value="<?php echo $this->session->userdata('periode'); ?>"><?php 
              if ($this->session->userdata('periode') == "1"){echo "Semester 1";} else {echo "Semester 2";}; ?></option>
            <option value="1">Semester 1</option>
            <option value="2">Semester 2</option>
            
            </select> -->

            <label for="inputState">Tahun</label>
            <select id="inputState" name="tahun" class="form-control" value="">
                <option hidden="true" value="<?php echo $this->session->userdata('tahun'); ?>"><?php echo $this->session->userdata('tahun'); ?></option>
            <?php 
            $currentYear = date('Y');
            for ($year = 2022; $year <= $currentYear; $year++) {
                echo '<option class="text-truncate" value="' . $year . '">' . $year . '</option>';
            }
            ?>
            
            </select>

          </li>
         <ul class="nav nav-pills ml-1 p-4">
               <li class="nav-item">
          <button type="submit" class="btn btn-primary">Pilih</button>
          </li>
          </ul>
          </ul>
          
           <?php echo form_close(); ?>
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->



<!-- jQuery -->
<script src="<?php echo base_url() ?>assets/plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="<?php echo base_url() ?>assets/plugins/jquery-ui/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="<?php echo base_url() ?>assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- DataTables  & Plugins -->
<script src="<?php echo base_url() ?>assets/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url() ?>assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?php echo base_url() ?>assets/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?php echo base_url() ?>assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="<?php echo base_url() ?>assets/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="<?php echo base_url() ?>assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="<?php echo base_url() ?>assets/plugins/jszip/jszip.min.js"></script>
<script src="<?php echo base_url() ?>assets/plugins/pdfmake/pdfmake.min.js"></script>
<script src="<?php echo base_url() ?>assets/plugins/pdfmake/vfs_fonts.js"></script>
<script src="<?php echo base_url() ?>assets/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="<?php echo base_url() ?>assets/plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="<?php echo base_url() ?>assets/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<!-- ChartJS -->
<script src="<?php echo base_url() ?>assets/plugins/chart.js/Chart.min.js"></script>
<!-- Sparkline -->
<script src="<?php echo base_url() ?>assets/plugins/sparklines/sparkline.js"></script>
<!-- JQVMap -->
<script src="<?php echo base_url() ?>assets/plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="<?php echo base_url() ?>assets/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
<!-- jQuery Knob Chart -->
<script src="<?php echo base_url() ?>assets/plugins/jquery-knob/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="<?php echo base_url() ?>assets/plugins/moment/moment.min.js"></script>
<script src="<?php echo base_url() ?>assets/plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="<?php echo base_url() ?>assets/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="<?php echo base_url() ?>assets/plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="<?php echo base_url() ?>assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="<?php echo base_url() ?>assets/dist/js/adminlte.js"></script>
<!-- AdminLTE for demo purposes -->
<!-- <script src="<?php echo base_url() ?>assets/dist/js/demo.js"></script> -->
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="<?php echo base_url() ?>assets/dist/js/pages/dashboard.js"></script>
<!-- Toastr -->
<script src="<?php echo base_url() ?>assets/plugins/toastr/toastr.min.js"></script>




<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/additional-methods.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/additional-methods.min.js"></script>



<script>
  $(document).ready(function() {
    $('.product-image-thumb').on('click', function () {
      var $image_element = $(this).find('img')
      $('.product-image').prop('src', $image_element.attr('src'))
      $('.product-image-thumb.active').removeClass('active')
      $(this).addClass('active')
    })
  })
</script>


   <script>
      
        document.addEventListener("DOMContentLoaded", function(event) { 
            var scrollpos = localStorage.getItem('scrollpos');
            if (scrollpos) window.scrollTo(0, scrollpos);
        });

        window.onbeforeunload = function(e) {
            localStorage.setItem('scrollpos', window.scrollY);
        };
    </script>


    

    

</body>
</html>
