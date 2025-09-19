<!DOCTYPE html>
<html>
    <head>
        <base target="_top">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="copyright" content="bathroomtomorrow.com">
        <meta name="author" content="บาธรูมดีไซน์ ไอ-สปา">
        <meta http-equiv=Content-Type content="text/html; charset=utf-8">
        <link rel="shortcut icon" type="image/png" href="https://bathroomtomorrow.com/BD/favicons/android-chrome-192x192.png">
        <!--favicons-->
        <!-- <link rel="icon" type="image/svg+xml" href="https://bathroomtomorrow.com/BD/favicons/favicon.svg">
        <link rel="shortcut icon" href="https://bathroomtomorrow.com/BD/favicons/favicon.ico" type="image/x-icon">
        <meta name="apple-mobile-web-app-title" content="I-SPA">
        <link rel="mask-icon" href="https://bathroomtomorrow.com/BD/favicons/safari-pinned-tab.svg"  color="#ffffff">
        <meta name="application-name" content="I-SPA"> -->
        <!-- <link rel="apple-touch-icon" sizes="57x57" href="https://bathroomtomorrow.com/BD/webicon/apple-icon-57x57.png">
        <link rel="apple-touch-icon" sizes="60x60" href="https://bathroomtomorrow.com/BD/webicon/apple-icon-60x60.png">
        <link rel="apple-touch-icon" sizes="72x72" href="https://bathroomtomorrow.com/BD/webicon/apple-icon-72x72.png">
        <link rel="apple-touch-icon" sizes="76x76" href="https://bathroomtomorrow.com/BD/webicon/apple-icon-76x76.png">
        <link rel="apple-touch-icon" sizes="114x114" href="https://bathroomtomorrow.com/BD/webicon/apple-icon-114x114.png">
        <link rel="apple-touch-icon" sizes="120x120" href="https://bathroomtomorrow.com/BD/webicon/apple-icon-120x120.png">
        <link rel="apple-touch-icon" sizes="144x144" href="https://bathroomtomorrow.com/BD/webicon/apple-icon-144x144.png">
        <link rel="apple-touch-icon" sizes="152x152" href="https://bathroomtomorrow.com/BD/webicon/apple-icon-152x152.png">
        <link rel="apple-touch-icon" sizes="180x180" href="https://bathroomtomorrow.com/BD/webicon/apple-icon-180x180.png">
        <link rel="icon" type="image/png" sizes="192x192"  href="https://bathroomtomorrow.com/BD/webicon/android-icon-192x192.png">
        <link rel="icon" type="image/png" sizes="32x32" href="https://bathroomtomorrow.com/BD/webicon/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="96x96" href="https://bathroomtomorrow.com/BD/webicon/favicon-96x96.png">
        <link rel="icon" type="image/png" sizes="16x16" href="https://bathroomtomorrow.com/BD/webicon/favicon-16x16.png">
        <link rel="manifest" href="https://bathroomtomorrow.com/BD/webicon/manifest.json">
        <meta name="msapplication-TileColor" content="#ffffff">
        <meta name="msapplication-TileImage" content="https://bathroomtomorrow.com/BD/webicon/ms-icon-144x144.png">
        <meta name="theme-color" content="#ffffff"> -->

        <!-- CDN  CSS Bootstrap5.2 -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
        
        <!-- Bootstrap Toggle -->
        <!-- <link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet"> -->

        <!-- CDN Datatable CSS-->
        <!-- <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css" rel="stylesheet"> -->
        <!-- <link href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.bootstrap5.min.css" rel="stylesheet"> -->

        <!-- CDN  FontAwesome CSS -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" />
        
        <!--<link href="https://ltschool.web.app/css/Bootstrapcolor.css" rel="stylesheet" type="text/css">-->
        <!-- Plugin -->
        <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/datatables.net-colresize-unofficial@latest/jquery.dataTables.colResize.css"> -->

        <link rel="stylesheet" type="text/css" href="Css.css"/>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

      <!-- CDN select2 -->
        <!--<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />-->   
        <style> 
            .input-group-text { background-color: #bdd6ff;}
          .dataTables_wrapper thead th, .dataTables_wrapper tr td {
              white-space: nowrap;
          }
          .dataTables_wrapper tr td:nth-child(2), .dataTables_wrapper thead th:nth-child(2) {
            /* width: 200px !important;  */
            /* word-break: unset;
            white-space: unset; */
            padding: .4rem .5rem;
          }
          .px200 {
            width: 200px;
            max-width: 200px;
            word-wrap: break-word;
          }
          /* table.dataTable {
              width: 100% !important;
              table-layout: auto;
          }
          table.dataTable th {
              resize: horizontal;
              overflow-x: auto;
              min-width: 50px;
              max-width: 500px;
          }
          /* table.dataTable th {
              min-width: 50px;
              padding-right: 10px;
          } 
          table.dataTable th:hover {
              cursor: col-resize;
          } */
          textarea { overflow:hidden; resize:none; } 
          .editable:hover { background-color: #bdd6ff; cursor: pointer; }
          .action-buttons { margin-bottom: 10px; }
          .action-buttons>.btn, .action-buttons>.btn-group {
              margin: .25rem .125rem;
          }
          .datetimepicker-input { width: 100%; }
          .bootstrap-datetimepicker-widget {width: 300px!important;}
          @media (max-width: 480px) {
            .input-group-text ,.input-group>.form-control{ width: 100% !important; border-radius: unset; margin-left: unset !important;}
          } 
          #map-container {
              flex: 2;
              position: relative;
          }
          #map { 
              position: relative;
              border: 0px solid black;
              border-radius: 10px;
              height: 80vh;  /* or as desired */
              width: 100%;  /* This means "100% of the width of its container", the .col-md-8 */   
          }
          /* สไตล์สำหรับกล่องค้นหาบนแผนที่ */
          .search-map-overlay {
              position: absolute;
              top: 10px;
              right: -10px;
              transform: translateX(-50%);
              z-index: 1000;              
              background-color: #fff;
              border-radius: 5px;
              box-shadow: 0 4px 15px rgba(0,0,0,0.1);
              display: flex;
              align-items: center;
              gap: 10px;
          }
          .search-map-overlay button {
              flex-grow: 1;
              border: 1px solid #ddd;
              border-radius: 5px;
              padding: 8px;
              font-size: 1.2em;              
              box-sizing: border-box;
          }
          .search-map-overlay button:hover {
              border-color: #007bff;
              box-shadow: 0 0 0 3px rgba(0,123,255,0.25);
              outline: none;
          }
          .location-list-item {
              margin-bottom: 15px;
              padding: 20px;
              border: none;
              border-radius: 12px;
              box-shadow: 0 4px 15px rgba(0,0,0,0.08);
              cursor: pointer;
              transition: transform 0.2s ease, box-shadow 0.2s ease;
              background-image: linear-gradient(to right, #b8d3ff, #b8eaff);
              display: flex;
              flex-direction: column;
              align-items: flex-start;
          }
          .location-list-item:nth-child(even) {
              /* background-image: linear-gradient(to right, #fae0e0, #fcf6b3); */
              background-image: linear-gradient(to right, #b8d3ff, #b8eaff);
          }
          .location-list-item:hover {
              transform: translateY(-3px);
              box-shadow: 0 6px 20px rgba(0,0,0,0.12);
          }

          /* ปรับปรุงโครงสร้าง listItem Header (รูปโปรไฟล์ + ชื่อ) */
          .list-profile-header {
              display: flex;
              align-items: center;
              margin-bottom: 10px;
              width: 100%;
          }
          .list-profile-header img {
              width: 70px;
              height: 70px;
              border-radius: 50%;
              border: 2px solid #ff3b00;
              object-fit: cover;
              margin-right: 15px;
              flex-shrink: 0;
          }
          .list-profile-info {
              flex-grow: 1;
          }
          .list-profile-info h6 {
              color: #555;
              font-size: 1em;
              font-weight: 600;
              line-height: 1.3;
          }
          .list-profile-info p {
              margin: 0;
              font-size: 0.9em;
              color: #555;
              line-height: 1.3;
          }
          .list-profile-info .grade-text {
              font-size: 0.85em;
              color: #777;
              font-weight: 500;
              margin-top: 3px;
              display: block;
              white-space: normal;
          }


          /* เส้นคั่นใน listItem */
          .list-item-divider {
              width: 100%;
              border: none;
              border-top: 1px solid rgba(0,0,0,0.1);
              margin: 5px 0 10px 0;
          }

          /* รายละเอียดแต่ละรายการใน listItem */
          .list-detail-row {
              display: flex;
              align-items: center;
              margin-bottom: 8px;
              font-size: 0.9em;
              color: #555;
          }
          .list-detail-row .list-icon {
              margin-right: 10px;
              color: #ff4700;
              font-size: 1.0em;
              flex-shrink: 0;
          }

    /* ---- Responsive Design (Mobile View) ---- */
      @media screen and (max-width: 768px) {
        
          /* ตำแหน่งที่ปักหมุดทั้งหมด (รายการ) สำหรับมือถือ: แนวนอน */
          #locations-list-container {
              width: 100%;
              overflow-x: auto;
              white-space: nowrap;
              -webkit-overflow-scrolling: touch;
              padding-bottom: 10px;
          }
          #locations-list {
              flex-direction: row;
              gap: 10px;
              /* padding-right: 15px; */
          }
          .location-list-item {
              flex-shrink: 0;
              /* width: 280px; */
              padding: 15px;
              box-shadow: 0 2px 8px rgba(0,0,0,0.08);
          }
          .list-profile-header {
              margin-bottom: 8px;
          }
          /*.list-profile-header img {
              width: 40px;
              height: 40px;
              margin-right: 10px;
          }
          .list-profile-info h3 {
              font-size: 1.1em;
          }*/
          .list-profile-info p, .list-profile-info .grade-text {
              font-size: 0.8em;
          }
          /*.list-item-divider {
              margin: 8px 0;
          }*/
          .list-detail-row {
              font-size: 0.85em;
              margin-bottom: 5px;
          }
          .list-detail-row .list-icon {
              font-size: 0.9em;
              margin-right: 8px;
          }
          .ratio.ratio-16x9 {
              --bs-aspect-ratio: 100%;
          }
      }
        </style>     
    </head>
    <body>

        <div id="page-container"><!-- <== start page-container -->
          <div id="content-wrap"><!-- <== start content-wrap -->
              
            <!-- ########################## Navbar Head ################################################################## -->
              
                <div class="headbar" >
                    <div class="container">
                      <div class="row">
                        <div class="col col-lg-6">ลงเวลาปฏิบัติงาน</div>
                        <div class="col col-lg-4 d-none d-xxl-block" style="text-align:right;"><a href="https://www.facebook.com/BathroomISPA" class="icon-circle-link" target="_blank"><i class="fa-brands fa-facebook icon-circle"></i> Bathroom Design i-spa </a></div>
                        <div class="col col-lg-2 d-none d-xxl-block" style="text-align:right;"><i class="fa fa-phone icon-circle"></i> 02-683 7322</div>
                      </div>
                    </div> 
                </div>

        <!-- ############# Content ############################################################################## -->

            <div class="container-xxl rounded shadow py-4 ">
                <div class="row">
                    <!-- <div class="col-md-12 mx-auto ">
                        <nav class="navbar navbar-expand-lg navbar-light bg-dark my-3">
                            <div class="container-fluid"> -->
                              <!-- <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                                <span class="navbar-toggler-icon"></span>
                              </button> -->
                                <!-- <span class="navbar-brand text-white m-auto"><i class="fas fa-search"></i> ค้นหาข้อมูล</span> -->
                                <!-- <div class="collapse navbar-collapse" id="navbarNav"> -->
                                    <!-- <ul class="navbar-nav ms-auto">
                                        <li class="nav-item ms-2"><button type='button' class='btn btn-success' id='btnPrint'><i class="fas fa-print"></i> พิมพ์ Change Log</button></li>
                                        <li class="nav-item ms-2"><button type='button' class='btn btn-warning' id='btnForm'><i class="fas fa-plus"></i> เพิ่มเอกสารใหม่</button></li>
                                        <li class="nav-item ms-2"><button type='button' class='btn btn-primary' id='btnHome'><i class="fas fa-home"></i> ย้อนกลับ</button></li>
                                    </ul> -->
                                <!-- </div> -->

                           <!-- </div>
                        </nav>
              
                    </div> -->
                    <!-- แท็บเมนูเลือกกรอกข้อมูลส่วนต่างๆ -->
                    <div class="col-md-12 mx-auto">
                      <ul class="nav nav-tabs">
                        <li class="nav-item">
                          <a id="btn-tab1" class="nav-link nav-item-tab bg-primary rounded-0 active text-white" onclick="openSection(1, this)" href="#">บันทึกลงเวลา</a>
                        </li>
                        <li class="nav-item">
                          <a class="nav-link nav-item-tab rounded-0" onclick="openSection(2, this)" href="#">ประวัติการลงเวลา</a>
                        </li>
                        <!-- <li class="nav-item">
                          <a class="nav-link nav-item-tab rounded-0" onclick="checkEmpty(3, this)" href="#">ผู้อนุมัติ</a>
                        </li> -->
                      </ul>
                    </div>                    
                </div>

              <section id="section1" class="section">
                <div class="container-xxl col-md-12 shadow rounded-1 py-3">
                  <div id="snapCanvas">

                    <div id="calendar" class="text-center fs-5 fw-bold mb-2 pt-4"></div>
                    <div id="clock" class="text-center mb-2" style="font-size: 3rem; line-height: 1; font-weight: 900;">00:00:00</div>
                    <div class="alert alert-info text-center" id="info"></div>
                    
                    <p class="alert alert-danger text-center" id="geo-error"></p>
                    <div id="map-container">
                      <div id="map"></div> 
                      <div class="search-map-overlay">
                          <button type='button' class='btn btn-xs' onclick='getCurrentLocation();'><i class='fa fa-location-crosshairs'></i></button>
                      </div>                     
                    </div>
                    <!-- ****** Camera section **** -->
                    <div id="camera" class="position-relative">
                      <button type="button" id="clockin" class="btn btn-primary position-absolute start-50 translate-middle" onclick="ClockIn()" style="top: 5%; z-index: 1;"><i class="fa-solid fa-camera"></i> บันทึกเวลา</button>
                      <div class="row">
                        <video autoplay id="video"></video>  
                      </div>                      
                      <!-- Time Tracker Button -->
                      <!-- <div class="row mt-3">   
                        <div class="form-group col text-center mb-3">
                          <button type="button" id="clockin" class="btn btn-primary" onclick="ClockIn()"><i class="fa-solid fa-camera"></i> บันทึกเวลา</button>
                          <input type="button" value="Clock Out" id="clockout" class="btn btn-warning" onclick="ClockOut()" />
                        </div>
                      </div> -->
                      <!-- Camera control buttons -->
                      <div class="row mt-2">
                        <div class="text-center">
                          <button class="btn btn-success" id="btnPlay" style="display:none">
                              <i class="fas fa-play"></i>
                          </button>
                          <button class="btn btn-success" id="btnPause" style="display:none">
                              <i class="fas fa-pause"></i>
                          </button>
                          <button class="btn btn-success" id="btnScreenshot" style="display:none">
                              <i class="fas fa-camera"></i>
                          </button>
                          <button class="btn btn-info" id="btnChangeCamera">
                            <i class="fas fa-sync-alt"></i>
                            <span>Switch camera</span>
                          </button>
                        </div>                        
                      </div>
                      <!-- screenshots -->
                      <div id="screenshots" style="display:none"></div>

                      <!-- #### canvas #### -->
                      <canvas id="canvas" style="display:none"></canvas>
                    </div>
                  </div>
                </div>
              </section>

              <section id="section2" class="section" style="display: none;">
                <div class="container-xxl col-md-12 shadow rounded-1 my-3">
                    <h5 class="pt-3 pb-2"><i class="fa fa-alarm-clock"></i><b> ประวัติการบันทึกข้อมูล</b></h5>
                    <hr class="list-item-divider">
                    <div id="locations-list-container">
                        <div id="locations-list">                          
                        </div>
                    </div>

                    <!-- <div class="table-responsive my-2" style="min-height: 50vmin; max-height: 100vmin;">
                      <table id="tablehistory" class="mx-auto display" style="width:100%">
                        <thead>
                            <tr>
                                <th>รอบ</th>
                                <th>ร้านค้า</th>
                                <th>พนง.PC</th>
                                <th>เป้ายอดร้าน</th>
                                <th>ยอดขายรวม VAT</th>
                                <th>ยอดหลังหัก GP+VAT</th>
                                <th>วันที่บันทึก</th>
                                <th>บันทึกโดย</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <td colspan="8"></td>
                            </tr>
                        </tfoot>
                      </table>
                    </div> -->
                </div>
              </section>
             
            </div>      

          </div><!-- <== end content-wrap -->
      <!-- ############# footer ###################################################### -->

            <footer id="footer" class="py-3 bg-dark text-white-50  div-footer" style="width: 100%;">
                    <div class="container text-center ">
                      <small> website created by IT  :  <a class="text-white" href="https://bathroomtomorrow.com">Bathroom Design i-spa Co.,Ltd. </a></small>
                    </div>
            </footer>

        </div><!-- <== end page-container-->

      <!-- ******** Loader image..... ******* -->
      <!-- <div id="loading" class="d-flex justify-content-center  align-items-center invisible"> 
        <div id="img" >
          <img src="https://semicon.github.io/img/ostrich_animation.gif" style="height:100%; width:100%; ">          
        </div> 
        <div id="text-load" >
          <h2 class="text-drak">L o a d i n g . . .</h2>
        </div>
      </div> -->
      <div id="loading" class="d-flex justify-content-center  align-items-center invisible">
        <div class="spinner-border" style="width: 3rem; height: 3rem;" role="status">
          <span class="visually-hidden">Loading...</span>
        </div>
      </div>
      

      <!-- ******** Modal login form ******* -->
      <?php include('login.html')?>


    <!-- 
      ## CDN JAVASCRIPT BOOTSTRP, DATATABLE, SWEETALERT
    -->  
      <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
      <!-- CDN Bootstrap5.2 JS -->
      <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous"></script>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.min.js"></script>
      <!-- Bootstrap Toggle -->
      <!-- <script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script> -->
        
      <!-- CDN datatable JS -->
      <!-- <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
      <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script> -->
      
      <!-- <script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
      <script src="https://cdn.datatables.net/responsive/2.3.0/js/responsive.bootstrap5.min.js"></script> -->
      <!-- <script src="https://cdn.datatables.net/fixedheader/3.3.1/js/dataTables.fixedHeader.min.js"</script> -->
      <!-- <link href='https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css' rel='stylesheet'>
      <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
      <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
      <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
      <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
      <script src="https://www.ninenik.com/js/vfs_fonts.js"></script> -->
      <!-- <script src="https://cdn.datatables.net/rowgroup/1.3.1/js/dataTables.rowGroup.min.js"></script> -->
      <!-- <link href='https://cdn.datatables.net/colreorder/2.1.1/css/colReorder.dataTables.min.css' rel='stylesheet'>
      <script src="https://cdn.datatables.net/colreorder/2.1.1/js/dataTables.colReorder.min.js"></script> -->
      <!-- <script src="https://cdn.jsdelivr.net/gh/jeffreydwalter/ColReorderWithResize@9ce30c640e394282c9e0df5787d54e5887bc8ecc/ColReorderWithResize.js"></script> -->
      <!-- colResizable JS -->
      <!-- <script src="https://cdn.jsdelivr.net/npm/colresizable@1.6.0/colResizable-1.6.min.js"></script> -->
      <!-- <script src="https://cdn.jsdelivr.net/npm/datatables.net-colresize-unofficial@latest/jquery.dataTables.colResize.js"></script> -->
      <!-- CDN sweetalert2@10 -->
      <script src="//cdn.jsdelivr.net/npm/sweetalert2@10"></script>

      <!-- CDN select2 -->
      <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

      <!-- bootstrapValidator  -->
      <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery.bootstrapvalidator/0.5.3/css/bootstrapValidator.min.css">
      <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.bootstrapvalidator/0.5.3/js/bootstrapValidator.min.js"></script> -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.10.2/moment.min.js"></script>

      <!-- Bootstrap DatePicker -->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/3.1.3/css/bootstrap-datetimepicker.min.css">
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/3.1.3/js/bootstrap-datetimepicker.min.js"></script>
      <!-- <link href="https://semicon.github.io/bootstrap-datepicker-thai/css/datepicker.css" rel="stylesheet"> -->
      <!-- <script src="https://semicon.github.io/bootstrap-datepicker-thai/js/bootstrap-datepicker.js"></script>
      <script src="https://semicon.github.io/bootstrap-datepicker-thai/js/bootstrap-datepicker-thai.js"></script>
      <script src="https://semicon.github.io/bootstrap-datepicker-thai/js/locales/bootstrap-datepicker.th.js" charset="UTF-8"></script> -->
      <!-- // html2canvas -->
      <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>

      <script src="https://cdn.jsdelivr.net/npm/ua-parser-js/dist/ua-parser.min.js"></script>
<!-- https://www.webdevdrops.com/en/how-to-access-device-cameras-with-javascript/ -->

      <script>
      /** เปิด/ปิด section **/
      function openSection(sectionNumb,item) {
        console.log(`section${sectionNumb},${item}`)
        event.preventDefault()
        let i, tabcontent, tablinks;
        tabcontent = document.getElementsByClassName("section");
        for (i = 0; i < tabcontent.length; i++) {
          tabcontent[i].style.display = "none";
        }
        tablinks = document.getElementsByClassName("nav-item-tab");
        for (i = 0; i < tablinks.length; i++) {
          tablinks[i].classList.remove('active', 'bg-primary', 'text-white');
        }
        // $(`section${sectionNumb}`).css( "display", "block")
        document.getElementById(`section${sectionNumb}`).style.display = "block";
        item.classList.add('active', 'bg-primary', 'text-white');

        if(sectionNumb == "2"){
          loadUserLogHistory();
        // }else{
        //   resetChkCom();
        }
      }        

      const showToast = (message, isSuccess = true) => {
        let stsIcon = isSuccess ? 'success' : 'error';
          Swal.fire({
            position: 'top-right',
            icon: stsIcon,
            title: message,
            showConfirmButton: false,
            timer: 2500,
            toast: true,
            timerProgressBar: true,
            didOpen: (toast) => {
              toast.addEventListener('mouseenter', Swal.stopTimer)
              toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
          });
          loadingEnd();
          // const toast = document.getElementById('toast');
          // const toastMessage = document.getElementById('toast-message');
          // toastMessage.textContent = message;
          // toast.className = `fixed top-5 right-5 p-4 rounded-lg text-white transition-transform z-50 ${isSuccess ? 'bg-green-500' : 'bg-red-500'}`;
          // toast.style.transform = 'translateX(0)';
          // setTimeout(() => { toast.style.transform = 'translateX(120%)'; }, 4000);
      };
      async function callApi(action, payload = {}) {
          loadingStart();
          try {
              // For 'login', 'checkIn', 'checkOut', ensure deviceToken is sent
              // if (['login', 'checkIn', 'checkOut'].includes(action)) {
              //     payload.deviceToken = getOrCreateDeviceToken();
              // }

              const response = await fetch("https://script.google.com/macros/s/AKfycbySEWn8CjDuYmkySSWN3925KFDLblFy1jRId1nSq_r5i_G6YEJMJetBjCGC9f61pvOVnw/exec", {
                  method: 'POST',
                  redirect: "follow", // Ensure redirect policy is followed
                  headers: { 'Content-Type': 'text/plain;charset=utf-8' }, // Often 'application/json' is preferred for JSON APIs
                  body: JSON.stringify({ action, payload })
              });

              if (!response.ok) {
                  // Attempt to read error message from response body if available
                  const errorText = await response.text();
                  try {
                      const errorJson = JSON.parse(errorText);
                      throw new Error(errorJson.message || `HTTP error! status: ${response.status} - ${errorText}`);
                  } catch (jsonError) {
                      throw new Error(`HTTP error! status: ${response.status} - ${errorText}`);
                  }
              }
              const result = await response.json();
              loadingEnd();
              return result;
          } catch (error) {
              console.error('API Call Error:', error);
              showToast(`เกิดข้อผิดพลาด: ${error.message}`, false);
              loadingEnd();
              return { success: false, message: error.message };
          }
      }
      

      /**  ******* ลงเวลาเข้างาน *********** **/    
      async function ClockIn(){

        // รับค่าที่ตั้งตำแหน่ง GPS จาก getlocation()
        // const gps = await getlocation();
        let clockDate = updateClockAndCalendar();
        console.log(clockDate);
        let dateString = clockDate.dateStamp + ' '+ clockDate.clockTime;
        let latlogString = userLocation.lat + ','+ userLocation.lng;
        const img_employee = snapshot(dateString, latlogString);
        // const employee = userNameEmp;
        console.log(img_employee)
        // const img_Sign = document.getElementById("img_Sign").value;
        $("#btnPause").click();
        loadingStart();
        try {
            // const { lat, lon } = await getLocation();
            const result = await callApi('checkIn', {userId: empID, fullName: userNameEmp, areaLoc: customerShop, dateStamp: clockDate.dateStamp, timeStamp: clockDate.clockTime, lat: userLocation.lat, lng: userLocation.lng, accuracy: userLocation.accuracy, stsCheckin: userLocation.stsCheckin, stsNetwork: userLocation.stsNetwork, deviceOs: uaString, imageData: img_employee[0], fileName: img_employee[1] } );
            console.log(result);
            if (result.success) { 
              showToast(result.message); 
              $('#camera').hide();
              $('#map-container').show();
            }else { 
              showToast(result.message, false);
            }
        } catch (error) { 
          showToast(error.message, false); document.getElementById('geo-error').textContent = error.message; document.getElementById('geo-error').style.display = 'block';
        }
      }
      /** บันทึกภาพ */
      // function snapshot(stampDate, stamplatlng) {
      //   const canvas = document.querySelector("#canvas");
      //   // $("#camera").hide()
      //   const screenshotsContainer = document.querySelector("#screenshots");
      //   const img = document.createElement("img");
      //   canvas.width = video.videoWidth;
      //   canvas.height = video.videoHeight;

      //   const ctx = canvas.getContext("2d");
      //   ctx.drawImage(video, 0, 0);

      //   // const fontPosition = {x:20, y:20}
      //   // let customText = stampDate;
        
      //   // add text
      //   ctx.shadowBlur = 7;
      //   ctx.shadowColor = "rgba(124, 124, 124, 0.7)";
      //   ctx.font = "16px Arial";
      //   ctx.fillStyle = "rgba(255, 255, 255, 1)";
      //   ctx.textBaseline = "top";
      //   ctx.textAlign = "left";
      //   ctx.fillText(`วันที่-เวลา: ${stampDate}`, 10, 10);
      //   ctx.fillText(`พิกัด: ${stamplatlng}`, 10, 30);

      //   // ctx.fillText(customText, fontPosition.x, fontPosition.y);

      //   img.src = canvas.toDataURL("image/png");
      //   screenshotsContainer.prepend(img);
        
      //   //ส่งค่าเพื่อไปเก็บยัง google drive
      //   const imageData = canvas.toDataURL("image/png")
      //   const fileName = (`${userNameEmp}-${stampDate}`)
      //   return [imageData, fileName]
      // }
      
      function getImageSize(dataURL) {
        const head = 'data:image/jpeg;base64,';
        const base64 = dataURL.substring(head.length);
        const binary = atob(base64);
        return binary.length; // ขนาดเป็น byte
      }

      function snapshot(stampDate, stamplatlng) {
        const canvas = document.querySelector("#canvas");
        const screenshotsContainer = document.querySelector("#screenshots");
        const img = document.createElement("img");

        // กำหนดขนาดใหม่ (ลดลงตามต้องการ)
        const maxWidth = 800; // ปรับตามต้องการ
        const maxHeight = 600; // ปรับตามต้องการ
        const scale = Math.min(maxWidth / video.videoWidth, maxHeight / video.videoHeight);
        const newWidth = video.videoWidth * scale;
        const newHeight = video.videoHeight * scale;

        // ปรับขนาด canvas
        canvas.width = newWidth;
        canvas.height = newHeight;
        const ctx = canvas.getContext("2d");

        // วาดภาพลง canvas โดยปรับขนาด
        ctx.drawImage(video, 0, 0, newWidth, newHeight);

        // เพิ่มข้อความ
        ctx.shadowBlur = 7;
        ctx.shadowColor = "rgba(124, 124, 124, 0.7)";
        ctx.font = "16px Arial";
        ctx.fillStyle = "rgba(255, 255, 255, 1)";
        ctx.textBaseline = "top";
        ctx.textAlign = "left";
        ctx.fillText(`วันที่-เวลา: ${stampDate}`, 10, 10);
        ctx.fillText(`พิกัด: ${stamplatlng}`, 10, 30);

        // แปลงเป็น JPEG คุณภาพ 0.7 (ปรับได้ตามต้องการ)
        const imageData = canvas.toDataURL("image/jpeg", 0.7);
        img.src = imageData;
        screenshotsContainer.prepend(img);

        // ใช้งานตรวจสอบขนาดไฟล์
        // const imageData = canvas.toDataURL("image/jpeg", 0.7);
        // const sizeInBytes = getImageSize(imageData);
        // const sizeInKB = sizeInBytes / 1024;
        // console.log(`ขนาดภาพ: ${sizeInKB.toFixed(2)} KB`);

        // if (sizeInKB > 300) {
        //   // ลองปรับ quality หรือขนาดใหม่
        //   const newQuality = 0.5;
        //   const newImageData = canvas.toDataURL("image/jpeg", newQuality);
        //   img.src = newImageData;
        // }else{
        //   img.src = imageData;
        // }
        // screenshotsContainer.prepend(img);

        // ส่งค่าเพื่อไปเก็บยัง google drive
        const fileName = (`${userNameEmp}-${stampDate}`);
        return [imageData, fileName];
      }

      </script>


      <script>
        var map;
        var currentMarker;
        var currentCircle;
        var markers = L.featureGroup();
        var userLocation = null;
        var uaString = null;
        var allLocations = []; // เก็บข้อมูลตำแหน่งทั้งหมดที่โหลดมา
        var isMobile = false; // ตัวแปรสำหรับตรวจสอบว่าเป็น Mobile View หรือไม่

        function showdeviceOs(userAgent){
          const uap = new UAParser();
          // The result depends on current window.navigator.userAgent value
          uap.setUA(userAgent); 
          const result = uap.getResult();         
          let uaDevice = result.device.type ? result.device.type : '-';
          let uaOs = result.os ? result.os : '-';
          uaString = uaDevice + ' / '+ uaOs ;
          return uaString;      
        }

        // --- RENDER FUNCTIONS ---
        function updateClockAndCalendar() {
            const now = new Date();
            const calendarEl = document.getElementById('calendar');
            const clockEl = document.getElementById('clock');
            const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            let calendarDate = now.toLocaleDateString('th-TH', dateOptions)
            calendarEl.textContent = calendarDate;
            const timeOptions = { hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23' };
            let clockTime = now.toLocaleTimeString('th-TH', timeOptions)
            clockEl.textContent = clockTime;    
            let dateStamp = now.toLocaleDateString('en-CA'); 
            return {dateStamp, clockTime}
        }
        
        document.addEventListener('DOMContentLoaded', function() {
          captureCamera();
          updateClockAndCalendar();
          setInterval(updateClockAndCalendar, 1000);
          map = L.map('map').setView([13.690947917725829, 100.52550601097941], 13); // Default to Bangkok, Thailand

          L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
          }).addTo(map);

          map.addLayer(markers);

          // map.on('click', function(e) {
          //   setMapPin(e.latlng.lat, e.latlng.lng);
          //   // togglePinForm(true); // เมื่อเลือกพิกัดบนแผนที่ ให้แสดงฟอร์ม
          // });
          // if(!latlon){          
          //   latlon = '13.690947917725829, 100.52550601097941';
          //   customerShop = 'I-SPA';
          //   console.log(latlon, customerShop);
          // }
          // getCurrentLocation();

          // loadPins();
          
          // ตรวจสอบขนาดหน้าจอเมื่อโหลดครั้งแรกและเมื่อมีการปรับขนาด
          // checkScreenWidth();
          // window.addEventListener('resize', checkScreenWidth);

          // ซ่อนฟอร์มเมื่อโหลดหน้าเว็บครั้งแรก (เฉพาะสำหรับ Desktop)
          // ส่วน Mobile จะถูกซ่อนด้วย CSS และ JS
        });

        /**
         * ตรวจสอบขนาดหน้าจอและปรับโหมดการแสดงผล (Mobile/Desktop)
         */
        // function checkScreenWidth() {
        //     const wasMobile = isMobile;
        //     isMobile = window.innerWidth <= 768; // 768px คือ breakpoint ที่กำหนดใน CSS media query

        //     if (isMobile !== wasMobile) { // ถ้าสถานะ Mobile View เปลี่ยนไป
        //         const pinFormSectionContent = document.getElementById('pinFormSectionContent');
        //         const pinFormModal = document.getElementById('pinFormModal');
        //         const sidebar = document.getElementById('sidebar');
        //         const hrDivider = document.querySelector('#sidebar > hr');

        //         if (isMobile) {
        //             // ย้ายเนื้อหาฟอร์มไปไว้ใน Modal
        //             if (pinFormSectionContent.parentNode !== pinFormModal) { // ตรวจสอบว่ายังไม่ได้ย้าย
        //                 pinFormModal.appendChild(pinFormSectionContent);
        //             }
        //             // pinFormModal.style.display = 'flex'; // จะถูกควบคุมด้วย class 'active'
        //             pinFormSectionContent.style.display = 'block'; // ให้เนื้อหาแสดงใน Modal
        //             if (hrDivider) hrDivider.style.display = 'none'; // ซ่อนเส้นคั่นใน Mobile
        //         } else { // กลับไป Desktop View
        //             // ย้ายเนื้อหาฟอร์มกลับไป Sidebar (ก่อน hr)
        //             if (pinFormSectionContent.parentNode !== sidebar) { // ตรวจสอบว่ายังไม่ได้ย้าย
        //               sidebar.insertBefore(pinFormSectionContent, hrDivider);
        //             }
        //             pinFormSectionContent.style.display = 'block'; // ให้เนื้อหาแสดงใน Sidebar
        //             if (hrDivider) hrDivider.style.display = 'block'; // แสดงเส้นคั่นใน Desktop
        //         }
        //         togglePinForm(false); // ซ่อนฟอร์มและแสดงปุ่มลอยเสมอเมื่อเปลี่ยนโหมด/โหลดใหม่
        //     }
        // }

        /**
         * ซ่อน/แสดงฟอร์มปักหมุด
         * @param {boolean} show ถ้า true คือแสดงฟอร์ม, false คือซ่อน
         */
        // function togglePinForm(show) {
        //     const pinFormSectionContent = document.getElementById('pinFormSectionContent');
        //     const floatingButton = document.getElementById('floatingPinButton');
        //     const hrDivider = document.querySelector('#sidebar > hr');
        //     const pinFormModal = document.getElementById('pinFormModal');

        //     if (isMobile) { // สำหรับ Mobile (ใช้ Modal)
        //         if (show) {
        //             pinFormModal.classList.add('active'); // แสดง Modal ด้วย active class (มี transition)
        //             floatingButton.style.display = 'none';
        //             // เมื่อเปิด Modal, เลื่อนไปบนสุดของ Modal (เพื่อให้เห็นฟอร์มตั้งแต่แรก)
        //             pinFormSectionContent.scrollTop = 0;
        //         } else {
        //             pinFormModal.classList.remove('active'); // ซ่อน Modal
        //             floatingButton.style.display = 'flex';
        //         }
        //         // ใน Mobile, hrDivider จะถูกซ่อนด้วย CSS media query
        //         if (hrDivider) hrDivider.style.display = 'none'; 

        //     } else { // สำหรับ Desktop (ใช้ Sidebar)
        //         if (show) {
        //             pinFormSectionContent.style.display = 'block';
        //             floatingButton.style.display = 'none';
        //             if (hrDivider) hrDivider.style.display = 'block';
        //             document.getElementById('sidebar').scrollTop = 0; // เลื่อน sidebar ไปบนสุด
        //         } else {
        //             pinFormSectionContent.style.display = 'none';
        //             floatingButton.style.display = 'flex';
        //             if (hrDivider) hrDivider.style.display = 'none';
        //         }
        //     }
        // }

        function setMapPin(lat, lng) {
          if (currentMarker) {
            map.removeLayer(currentMarker);
          }
          currentMarker = L.marker([lat, lng]).addTo(map)
            .bindPopup('ตำแหน่งของคุณ').openPopup();

          // circle = L.circle([lat, lng], {
          //     color: 'red',
          //     fillColor: '#f03',
          //     fillOpacity: 0.5,
          //     radius: 50
          // }).addTo(map);

          // document.getElementById('latitude').value = lat.toFixed(6);
          // document.getElementById('longitude').value = lng.toFixed(6);
          // document.getElementById('current-coords').textContent = `เลือก: ละติจูด ${lat.toFixed(6)}, ลองจิจูด ${lng.toFixed(6)}`;
        }

        function setMapcircle(lat, lng) {
          if (currentCircle) {
            map.removeLayer(currentCircle);
          }
          currentCircle = L.circle([lat, lng], {
              color: 'red',
              fillColor: '#f03',
              fillOpacity: 0.5,
              radius: 50
          }).addTo(map);
        }
        // ตรวจสอบพิกัด
        function checkLocation(lat, lng, targetLat, targetLng) {
          // const targetLat = 16.743135515386793;
          // const targetLng = 100.30341358606762;

          console.log(lat, lng, targetLat, targetLng)
          const distance = calculateDistance(lat, lng, targetLat, targetLng);
          console.log(distance)


          if (distance > 0.05) {
            return 'นอกพื้นที่ลงเวลา';
          } else {
            return 'ในพื้นที่ลงเวลา';
          }
        }

        // --- GEOLOCATION ---
        // function getLocation() {
        //     return new Promise((resolve, reject) => {
        //         if (!navigator.geolocation) { reject({ message: "เบราว์เซอร์ของคุณไม่รองรับ Geolocation" }); } else {
        //             const statusEl = document.getElementById('geo-error');
        //             if (statusEl) statusEl.textContent = 'กำลังขออนุญาตเข้าถึงตำแหน่ง...';
        //             navigator.geolocation.getCurrentPosition(
        //                 (position) => { if (statusEl) statusEl.textContent = 'ตรวจสอบตำแหน่งสำเร็จ'; resolve({ lat: position.coords.latitude, lon: position.coords.longitude }); },
        //                 () => { reject({ message: "ไม่สามารถเข้าถึงตำแหน่งได้ กรุณาเปิด Location บนอุปกรณ์ของคุณ" }); },
        //                 { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
        //             );
        //         }
        //     });
        // }

        // function getCurrentLocation() {
        //   const geoErrorDiv = document.getElementById('geo-error');
        //   geoErrorDiv.style.display = 'block';

        //   if (geoErrorDiv) geoErrorDiv.textContent = 'กำลังขออนุญาตเข้าถึงตำแหน่ง...';

        //   // if (!silent) geoErrorDiv.textContent = '';

        //   if (navigator.geolocation) {
        //     navigator.geolocation.getCurrentPosition(
        //       function(position) {
        //         const lat = position.coords.latitude;
        //         const lng = position.coords.longitude;
        //         const accuracy = position.coords.accuracy;

        //         const coordinates = latlon;
        //         const [targetLat, targetLng] = coordinates.split(",").map(item => parseFloat(item.trim()));  
        //         // const targetLat = 13.6909582;
        //         // const targetLng = 100.5255488;

        //         // if (silent) {
        //         setMapPin(lat, lng);
        //         setMapcircle(targetLat, targetLng);
        //         map.setView([lat, lng], 30);
        //         let stsCheckin = checkLocation(lat, lng, targetLat, targetLng);
        //         let stsNetwork = navigator.connection.type ? navigator.connection.type : '-';

        //         currentMarker.bindPopup(`คุณอยู่${stsCheckin}`).openPopup();
        //         userLocation = { lat: lat, lng: lng ,accuracy: accuracy, stsCheckin: stsCheckin, stsNetwork: stsNetwork};
        //         console.log(userLocation)
                    
        //         // ดึงชื่อที่อยู่จากพิกัด (Reverse Geocoding)
        //             // fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`)
        //             //     .then(response => response.json())
        //             //     .then(data => {
        //             //     console.log(data)
        //             //         const address = data.display_name;
        //             //         console.log(address)
        //             //     })    
        //                     // const address = "";
        //                     document.getElementById('info').innerHTML = `
        //                         <p><strong>${userNameEmp}</strong></p>
        //                         <p><strong>พิกัด: </strong> ${lat}, ${lng}</p>
        //                         <!-- <p><strong>accuracy: </strong> ${accuracy}</p> -->
        //                         <p><strong>DeviceOs: </strong> ${showdeviceOs(navigator.userAgent)}</p>
        //                         <p><strong>Network: </strong> ${stsNetwork}</p> 
        //                         <button type="button" id="stsCheckin" class="btn"><i class="fa-solid fa-location-dot"></i> คุณอยู่${stsCheckin}</button>
        //                     `;
        //                     // let txtstsCheckin = (stsCheckin="คุณอยู่นอกเขตพื้นที่ลงเวลา")? `<span class="badge bg-danger">${stsCheckin}</span>` : `<span class="badge bg-success">${stsCheckin}</span>` 
        //                     (stsCheckin =="นอกพื้นที่ลงเวลา")? $('#stsCheckin').addClass('btn-danger') : $('#stsCheckin').addClass('btn-success'); 
        //                     document.getElementById('stsCheckin').addEventListener('click', () => {
        //                       $('#camera').show();                              
        //                       $('#map-container').hide();
        //                     });


        //                     // marker.bindPopup(`<b>ที่อยู่:</b> ${address}<br><b>อุปกรณ์:</b> ${navigator.userAgent}<br><b>Network:</b> ${navigator.connection ? navigator.connection.effectiveType : 'ไม่ทราบ'}`).openPopup();
                        
        //                 // .catch(error => {
        //                 //     console.error("Error fetching address:", error);
        //                 //     document.getElementById('info').innerHTML = `
        //                 //         <h3>ข้อมูลตำแหน่งและอุปกรณ์</h3>
        //                 //         <p><strong>พิกัด:</strong> ${lat}, ${lng}</p>
        //                 //         <p><strong>ชื่ออุปกรณ์:</strong> ${navigator.userAgent}</p>
        //                 //         <p><strong>Network:</strong> ${navigator.connection ? navigator.connection.effectiveType : 'ไม่ทราบ'}</p>
        //                 //     `;
        //                 // });
        //             // togglePinForm(true);
        //         // }
        //       if (geoErrorDiv) geoErrorDiv.textContent = 'ตรวจสอบตำแหน่งสำเร็จ';
        //         geoErrorDiv.style.display = 'none';
        //       },
        //       function(error) {
        //         // if (!silent) {
        //             let errorMessage = "การระบุตำแหน่งผิดพลาด: ";
        //             switch(error.code) {
        //               case error.PERMISSION_DENIED:
        //                 errorMessage += "ผู้ใช้ปฏิเสธการขอเข้าถึงตำแหน่ง.";
        //                 break;
        //               case error.POSITION_UNAVAILABLE:
        //                 errorMessage += "ข้อมูลตำแหน่งไม่พร้อมใช้งาน.";
        //                 break;
        //               case error.TIMEOUT:
        //                 errorMessage += "หมดเวลาในการขอตำแหน่งผู้ใช้.";
        //                 break;
        //               case error.UNKNOWN_ERROR:
        //                 errorMessage += "เกิดข้อผิดพลาดที่ไม่ทราบสาเหตุ.";
        //                 break;
        //             }
        //             geoErrorDiv.textContent = errorMessage;
        //             console.error("Geolocation error:", error);
        //         // }
        //       }
        //     );
        //   } else {
        //     // if (!silent) {
        //         geoErrorDiv.textContent = "เบราว์เซอร์นี้ไม่รองรับการระบุตำแหน่งทางภูมิศาสตร์.";
        //     // }
        //   }
        // }

        function getCurrentLocation() {
            if(!latlon){          
              latlon = '13.690947917725829, 100.52550601097941';
              customerShop = 'I-SPA';
              console.log(latlon, customerShop);
            }
            const geoErrorDiv = document.getElementById('geo-error');
            if (!geoErrorDiv) return;

            geoErrorDiv.style.display = 'block';
            geoErrorDiv.textContent = 'กำลังขออนุญาตเข้าถึงตำแหน่ง...';

            // ตรวจสอบว่าเบราว์เซอร์รองรับ geolocation หรือไม่
            if (!navigator.geolocation) {
                geoErrorDiv.textContent = "เบราว์เซอร์นี้ไม่รองรับการระบุตำแหน่งทางภูมิศาสตร์.";
                return;
            }

            // ตั้งค่า options: timeout และ enableHighAccuracy
            const options = {
                timeout: 10000, // 10 วินาที
                enableHighAccuracy: true, // ให้ความแม่นยำสูงสุด
            };

            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    const accuracy = position.coords.accuracy;

                    // ตรวจสอบว่า latlon ถูกกำหนดหรือไม่
                    if (typeof latlon === 'undefined' || !latlon || latlon == '') {
                        geoErrorDiv.textContent = "ไม่พบพิกัดเป้าหมาย (latlon)";
                        return;                        
                    }

                    const [targetLat, targetLng] = latlon.split(",").map(item => parseFloat(item.trim()));

                    // ทำงานต่อเมื่อได้พิกัด
                    setMapPin(lat, lng);
                    setMapcircle(targetLat, targetLng);
                    map.setView([lat, lng], 30);
                    let stsCheckin = checkLocation(lat, lng, targetLat, targetLng);
                    let stsNetwork = navigator.connection ? navigator.connection.type ? navigator.connection.type: '-' : '-';
                    currentMarker.bindPopup(`คุณอยู่${stsCheckin}`).openPopup();
                    userLocation = { lat: lat, lng: lng, accuracy: accuracy, stsCheckin: stsCheckin, stsNetwork: stsNetwork };
                    console.log(userLocation);

                    document.getElementById('info').innerHTML = `
                        <p><strong>${userNameEmp}</strong></p>
                        <p><strong>พิกัด: </strong> ${lat}, ${lng}</p>
                        <p><strong>DeviceOs: </strong> ${showdeviceOs(navigator.userAgent)}</p>
                        <p><strong>Network: </strong> ${stsNetwork}</p>
                        <button type="button" id="stsCheckin" class="btn"><i class="fa-solid fa-location-dot"></i> คุณอยู่${stsCheckin}</button>
                    `;
                    (stsCheckin == "นอกพื้นที่ลงเวลา") ? $('#stsCheckin').addClass('btn-danger') : $('#stsCheckin').addClass('btn-success');
                    document.getElementById('stsCheckin').addEventListener('click', () => {
                        $('#camera').show();
                        $('#map-container').hide();
                        $('#btnPlay').click();
                    });

                    geoErrorDiv.textContent = 'ตรวจสอบตำแหน่งสำเร็จ';
                    geoErrorDiv.style.display = 'none';
                },
                function(error) {
                    let errorMessage = "การระบุตำแหน่งผิดพลาด: ";
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            errorMessage += "ผู้ใช้ปฏิเสธการขอเข้าถึงตำแหน่ง.";
                            break;
                        case error.POSITION_UNAVAILABLE:
                            errorMessage += "ข้อมูลตำแหน่งไม่พร้อมใช้งาน.";
                            break;
                        case error.TIMEOUT:
                            errorMessage += "หมดเวลาในการขอตำแหน่งผู้ใช้.";
                            break;
                        case error.UNKNOWN_ERROR:
                            errorMessage += "เกิดข้อผิดพลาดที่ไม่ทราบสาเหตุ.";
                            break;
                    }
                    geoErrorDiv.textContent = errorMessage;
                    console.error("Geolocation error:", error);
                },
                options // ส่ง options เข้าไป
            );
        }

        function calculateDistance(lat1, lon1, lat2, lon2) {
            const R = 6371; // Radius of Earth in kilometers
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a =
                Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                Math.sin(dLon / 2) * Math.sin(dLon / 2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            const distance = R * c; // Distance in km
            return distance;
        }

        // function savePin() {
        //   const latitude = document.getElementById('latitude').value;
        //   const longitude = document.getElementById('longitude').value;
        //   const studentHouseName = document.getElementById('studentHouseName').value;
        //   const studentGrade = document.getElementById('studentGrade').value;
        //   const pinnedPlaceName = document.getElementById('pinnedPlaceName').value;
        //   const description = document.getElementById('description').value;
        //   const teacherContactName = document.getElementById('teacherContactName').value;
        //   const contactInfo = document.getElementById('contactInfo').value;
        //   const profilePictureInput = document.getElementById('profilePictureFile');
        //   const file = profilePictureInput.files[0];

        //   const saveSuccessDiv = document.getElementById('save-success');
        //   const saveErrorDiv = document.getElementById('save-error');
        //   saveSuccessDiv.textContent = '';
        //   saveErrorDiv.textContent = '';

        //   if (!latitude || !longitude || !studentHouseName || !studentGrade || !pinnedPlaceName) {
        //     saveErrorDiv.textContent = 'ละติจูด, ลองจิจูด, ชื่อบ้านนักเรียน, ระดับชั้นเรียน และชื่อสถานที่ปักหมุด จำเป็นต้องกรอก.';
        //     return;
        //   }

        //   if (file) {
        //     const MAX_FILE_SIZE_MB = 5;
        //     if (file.size > MAX_FILE_SIZE_MB * 1024 * 1024) {
        //         saveErrorDiv.textContent = `ขนาดไฟล์เกิน ${MAX_FILE_SIZE_MB}MB โปรดเลือกไฟล์ที่เล็กลง`;
        //         return;
        //     }

        //     const reader = new FileReader();
        //     reader.onloadend = function() {
        //       const base64Image = reader.result;
        //       savePinData(latitude, longitude, studentHouseName, studentGrade, pinnedPlaceName, description, teacherContactName, contactInfo, base64Image, file.name);
        //     };
        //     reader.onerror = function(error) {
        //       saveErrorDiv.textContent = 'เกิดข้อผิดพลาดในการอ่านไฟล์: ' + error.message;
        //       console.error("File reader error:", error);
        //     };
        //     reader.readAsDataURL(file);
        //   } else {
        //     savePinData(latitude, longitude, studentHouseName, studentGrade, pinnedPlaceName, description, teacherContactName, contactInfo, null, null);
        //   }
        // }

        // function savePinData(latitude, longitude, studentHouseName, studentGrade, pinnedPlaceName, description, teacherContactName, contactInfo, base64Image, fileName) {
        //   const saveSuccessDiv = document.getElementById('save-success');
        //   const saveErrorDiv = document.getElementById('save-error');

        //   saveSuccessDiv.textContent = 'กำลังบันทึกและอัปโหลดรูปโปรไฟล์ (อาจใช้เวลาสักครู่)...';
        //   saveErrorDiv.textContent = '';

        //   const data = {
        //     latitude: parseFloat(latitude),
        //     longitude: parseFloat(longitude),
        //     studentHouseName: studentHouseName,
        //     studentGrade: studentGrade,
        //     pinnedPlaceName: pinnedPlaceName,
        //     description: description,
        //     teacherContactName: teacherContactName,
        //     contactInfo: contactInfo,
        //     base64Image: base64Image,
        //     fileName: fileName
        //   };

        //   google.script.run
        //     .withSuccessHandler(function(response) {
        //       saveSuccessDiv.textContent = response.message;
        //       clearForm();
        //       togglePinForm(false); // ซ่อนฟอร์มเมื่อบันทึกสำเร็จ
        //       loadPins();
        //     })
        //     .withFailureHandler(function(error) {
        //       saveErrorDiv.textContent = 'เกิดข้อผิดพลาดในการบันทึกตำแหน่ง: ' + error.message;
        //       console.error("Save pin error:", error);
        //     })
        //     .saveLocation(data);
        // }

        // function clearForm() {
        //     document.getElementById('studentHouseName').value = '';
        //     document.getElementById('studentGrade').value = '';
        //     document.getElementById('pinnedPlaceName').value = '';
        //     document.getElementById('description').value = '';
        //     document.getElementById('teacherContactName').value = '';
        //     document.getElementById('contactInfo').value = '';
        //     document.getElementById('profilePictureFile').value = '';
        //     document.getElementById('latitude').value = '';
        //     document.getElementById('longitude').value = '';
        //     document.getElementById('current-coords').textContent = '';
        //     if (currentMarker) {
        //         map.removeLayer(currentMarker);
        //         currentMarker = null;
        //     }
        // }

        // function loadPins() {
        //   markers.clearLayers();
          
        //   const locationsListDiv = document.getElementById('locations-list');
        //   locationsListDiv.innerHTML = 'กำลังโหลดข้อมูล...';
          
        //   google.script.run
        //     .withSuccessHandler(function(locations) {
        //       allLocations = locations;
        //       filterLocations(); // แสดงข้อมูลทั้งหมดเริ่มต้น
        //       hideLoader()
        //     })
        //     .withFailureHandler(function(error) {
        //       const locationsListDiv = document.getElementById('locations-list');
        //       locationsListDiv.innerHTML = '<div class="error-message">เกิดข้อผิดพลาดในการโหลดข้อมูล: ' + error.message + '</div>';
        //       console.error("Error loading locations:", error);
        //       hideLoader()
        //     })
        //     .getLocations();
        // }

        // /**
        //  * กรองและแสดงตำแหน่งตามคำค้นหา
        //  */
        // function filterLocations() {
        //     const locationsListDiv = document.getElementById('locations-list');
        //     const searchTerm = document.getElementById('searchBox').value.toLowerCase().trim();

        //     let locationsToDisplay = [];

        //     if (searchTerm === '') {
        //         locationsToDisplay = allLocations;
        //     } else {
        //         locationsToDisplay = allLocations.filter(loc => {
        //             const studentHouse = loc.studenthousename ? String(loc.studenthousename).toLowerCase() : ''; // แก้ไขตรงนี้
        //             const studentGrade = loc.studentgrade ? String(loc.studentgrade).toLowerCase() : ''; // แก้ไขตรงนี้
        //             const placeName = loc.pinnedplacename ? String(loc.pinnedplacename).toLowerCase() : ''; // แก้ไขตรงนี้
        //             const teacherContact = loc.teachercontactname ? String(loc.teachercontactname).toLowerCase() : ''; // แก้ไขตรงนี้
        //             const contact = loc.contactinfo ? String(loc.contactinfo).toLowerCase() : ''; // แก้ไขตรงนี้ (บรรทัดที่เกิดปัญหา)
        //             const desc = loc.description ? String(loc.description).toLowerCase() : ''; // แก้ไขตรงนี้

        //             return studentHouse.includes(searchTerm) ||
        //                   studentGrade.includes(searchTerm) ||
        //                   placeName.includes(searchTerm) ||
        //                   teacherContact.includes(searchTerm) ||
        //                   contact.includes(searchTerm) ||
        //                   desc.includes(searchTerm);
        //         });
        //     }
            
        //     displayLocations(locationsToDisplay);;
        // }

        async function loadUserLogHistory() {
            const result = await callApi('getReportData', { requestingUserId: empID });
            console.log({ requestingUserId: empID });
            const locationsListDiv = document.getElementById('locations-list');
            locationsListDiv.innerHTML = '';
            if (result.success && result.data.length > 0) {
                console.log(result)
                // คำนวณวันที่ 15 วันก่อน
                // const currentDate = new Date('2025-09-01');
                // const fifteenDaysAgo = new Date(currentDate);
                // fifteenDaysAgo.setDate(currentDate.getDate() - 15);

                // // กรองข้อมูลที่มี datestamp อยู่ในช่วง 15 วันย้อนหลัง
                // const filteredData = data.filter(item => {
                //     const itemDate = new Date(item.datestamp);
                //     return itemDate >= fifteenDaysAgo && itemDate <= currentDate;
                // });
                // เรียงลำดับจาก datestamp และ timestamp ล่าสุดขึ้นต้นก่อน
                result.data.sort((a, b) => {
                    // ถ้า datestamp ต่างกัน ให้เรียงตาม datestamp
                    if (a.datestamp > b.datestamp) return -1;
                    if (a.datestamp < b.datestamp) return 1;
                    // ถ้า datestamp เท่ากัน ให้เรียงตาม timestamp
                    const timeA = a.timestamp.split(':').map(Number);
                    const timeB = b.timestamp.split(':').map(Number);
                    if (timeA[0] > timeB[0]) return -1;
                    if (timeA[0] < timeB[0]) return 1;
                    if (timeA[1] > timeB[1]) return -1;
                    if (timeA[1] < timeB[1]) return 1;
                    if (timeA[2] > timeB[2]) return -1;
                    if (timeA[2] < timeB[2]) return 1;
                    return 0;
                    // return b.timestamp.localeCompare(a.timestamp);
                });

                console.log(result);
                //  result.data.sort((a, b) => new Date(b.date.split('/').reverse().join('-')) - new Date(a.date.split('/').reverse().join('-')));
                 result.data.forEach(row => {
                    const listItem = document.createElement('div');
                    listItem.className = 'location-list-item';
                    listItem.innerHTML = `
                      <div class="list-profile-header">                        
                        ${row.imgemployeeurl && row.imgemployeeurl.trim() !== '' && !row.imgemployeeurl.startsWith('-') ? `<a href="${row.imgemployeeurl}" data-toggle="lightbox" data-type="image" data-size="xl"><img src="${row.imgemployeeurl}" alt="Profile" class="profile-icon"></a>` : ''}
                        <div class="list-profile-info">
                          <h6>${row.fullname || 'ไม่ระบุชื่อ'}</h6>
                          <p class="grade-text"><i class="fa-solid fa-calendar"></i> วัน: ${row.datestamp ? new Date(row.datestamp).toLocaleDateString('en-CA') : '-'}</p>
                          <p class="grade-text"><i class="fa-solid fa-clock"></i> เวลา: ${row.timestamp || '-'}</p>
                          <span class="grade-text"><i class="fas fa-map-pin"></i> พิกัด: ${row.lat || ''} ${row.lng || ''}</span>
                        </div>
                      </div>
                      <hr class="list-item-divider">
                      <div class="list-detail-row text-wrap">
                          <span class="list-icon fas fa-id-card"></span> สถานที่พิกัด: ${row.location || 'ไม่ระบุ'}
                      </div>
                      <div class="list-detail-row">
                          <span class="list-icon fas fa-thumbtack"></span> สถานะ: ${row.stscheckin || 'ไม่ระบุ'}
                      </div>
                      <!-- <div class="list-detail-row">
                          <span class="list-icon fas fa-location-crosshairs"></span> accuracy: ${row.accuracy}
                      </div> -->
                    `;                    
                    locationsListDiv.appendChild(listItem);
                    document.querySelectorAll('[data-toggle]').forEach(el => el.addEventListener('click', Lightbox.initialize));

                    // const tr = document.createElement('tr');
                    // tr.innerHTML = `<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">${row.date}</td><td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">${row.checkInTime}</td><td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">${row.checkInStatus}</td><td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">${row.checkOutTime}</td><td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">${row.checkOutStatus}</td>`;
                    // tableBody.appendChild(tr);
                });
            } else {
                locationsListDiv.innerHTML = `<p class="alert alert-danger">ไม่พบประวัติการลงเวลา</p>`;
                return;
            }
        }

        /**
         * แสดงตำแหน่งที่กำหนดลงบนแผนที่และในรายการ
         * @param {Array} locationsToDisplay - อาร์เรย์ของตำแหน่งที่ต้องการแสดง
         */
        function displayLocations(locationsToDisplay) {
            markers.clearLayers();
            const locationsListDiv = document.getElementById('locations-list');
            locationsListDiv.innerHTML = '';

            if (locationsToDisplay.length === 0) {
                locationsListDiv.textContent = 'ไม่พบตำแหน่งที่ตรงกับการค้นหา.';
                return;
            }

            const newMarkers = [];
            locationsToDisplay.forEach(function(loc) {
                const lat = parseFloat(loc.latitude);
                const lng = parseFloat(loc.longitude);

                if (isNaN(lat) || isNaN(lng)) {
                  console.warn("พิกัดไม่ถูกต้องสำหรับตำแหน่ง:", loc);
                  return;
                }

                let distanceText = 'ไม่ระบุระยะทาง';
                if (userLocation) {
                    const dist = calculateDistance(userLocation.lat, userLocation.lng, lat, lng);
                    distanceText = `ประมาณ ${dist.toFixed(2)} กม.`;
                }

                let markerIcon;
                if (loc.profilepictureurl && loc.profilepictureurl.trim() !== '' && !loc.profilepictureurl.startsWith('UPLOAD_FAILED')) {
                    markerIcon = L.divIcon({
                        className: 'glowing-circle-marker', // ใช้ class ใหม่สำหรับ marker icon ที่มีรัศมี
                        html: `
                            <div class="pulse-effect"></div>
                            <img src="${loc.profilepictureurl}" class="profile-icon" style="width: 40px; height: 40px;">
                        `,
                        iconSize: [40, 40],
                        iconAnchor: [20, 40],
                        popupAnchor: [0, -40]
                    });
                } else {
                    markerIcon = new L.Icon.Default();
                }

                const marker = L.marker([lat, lng], { icon: markerIcon });
                newMarkers.push(marker);

                const popupContent = `
                  <div class="popup-header">
                      <img src="${loc.profilepictureurl && !loc.profilepictureurl.startsWith('UPLOAD_FAILED') ? loc.profilepictureurl : 'https://lh3.googleusercontent.com/d/1VP1dDa8RzpjereZ5GDSZEgGWGxdGyrIh'}" alt="Profile Picture">
                      <h4>${loc.studenthousename || 'ไม่ระบุชื่อบ้าน'}</h4>
                  </div>
                  <div class="popup-body">
                      <div class="popup-detail-row">
                          <span class="popup-detail-label"><i class="fas fa-id-card"></i> ระดับชั้นเรียน:</span>
                          <span class="popup-detail-value">${loc.studentgrade || 'ไม่ระบุ'}</span>
                      </div>
                      <div class="popup-detail-row">
                          <span class="popup-detail-label"><i class="fas fa-map-marker-alt"></i> สถานที่ปักหมุด:</span>
                          <span class="popup-detail-value">${loc.pinnedplacename || 'ไม่ระบุ'}</span>
                      </div>
                      <div class="popup-detail-row">
                          <span class="popup-detail-label"><i class="fas fa-user-tie"></i> ผู้ติดต่อ (ครู):</span>
                          <span class="popup-detail-value">${loc.teachercontactname || 'ไม่ระบุ'}</span>
                      </div>
                      <div class="popup-detail-row">
                          <span class="popup-detail-label"><i class="fas fa-phone"></i> เบอร์โทร:</span>
                          <span class="popup-detail-value">${loc.contactinfo || 'ไม่ระบุ'}</span>
                      </div>
                      <div class="popup-detail-row">
                          <span class="popup-detail-label"><i class="fas fa-info-circle"></i> รายละเอียด:</span>
                          <span class="popup-detail-value description">${loc.description || 'ไม่มีรายละเอียดเพิ่มเติม'}</span>
                      </div>
                      <div class="popup-detail-row">
                          <span class="popup-detail-label"><i class="fas fa-road"></i> ระยะทาง:</span>
                          <span class="popup-detail-value">${distanceText}</span>
                      </div>
                      ${loc.profilepictureurl && loc.profilepictureurl.startsWith('UPLOAD_FAILED') ? `<p style="color: red; font-size: 0.8em; margin-top: 10px;">อัปโหลดรูปภาพไม่สำเร็จ: ${loc.profilepictureurl.substring(14)}</p>` : ''}
                  </div>
                  <div class="popup-footer">
                      ปักหมุดโดย: ${loc.useremail} (${loc.timestamp})
                      <br>
                      <a href="https://www.google.com/maps/dir/?api=1&destination=${lat},${lng}" target="_blank" style="color: #007bff; text-decoration: none; font-weight: bold;">
                        <i class="fas fa-directions"></i> นำทาง
                      </a>
                  </div>
                `;
                marker.bindPopup(popupContent, { maxWidth: 300 });
                const listItem = document.createElement('div');
                listItem.className = 'location-list-item';
                listItem.innerHTML = `
                  <div class="list-profile-header">
                    ${loc.profilepictureurl && loc.profilepictureurl.trim() !== '' && !loc.profilepictureurl.startsWith('UPLOAD_FAILED') ? `<img src="${loc.profilepictureurl}" alt="Profile" class="profile-icon">` : ''}
                    <div class="list-profile-info">
                      <h3>${loc.studenthousename || 'ไม่ระบุชื่อบ้าน'}</h3>
                      <p>${loc.pinnedplacename || 'ไม่ระบุสถานที่'}</p>
                      <span class="grade-text"><i class="fas fa-id-card"></i> ชั้น: ${loc.studentgrade || 'ไม่ระบุ'}</span>
                    </div>
                  </div>
                  <hr class="list-item-divider">
                  <div class="list-detail-row">
                      <span class="list-icon fas fa-user-tie"></span> ผู้ติดต่อ: ${loc.teachercontactname || 'ไม่ระบุ'}
                  </div>
                  <div class="list-detail-row">
                      <span class="list-icon fas fa-map-location-dot"></span> เบอร์โทร: ${loc.contactinfo || 'ไม่ระบุ'}
                  </div>
                  <div class="list-detail-row">
                      <span class="list-icon fas fa-road"></span> ระยะทาง: ${distanceText}
                  </div>
                `;
                listItem.onclick = function() {
                  map.setView([lat, lng], 15);
                  marker.openPopup();
                };
                locationsListDiv.appendChild(listItem);
            });
            
            markers.addLayer(L.featureGroup(newMarkers));
            
            if (locationsToDisplay.length === 1) {
                const loc = locationsToDisplay[0];
                map.setView([parseFloat(loc.latitude), parseFloat(loc.longitude)], 15);
            } else if (locationsToDisplay.length > 1) {
                const bounds = new L.LatLngBounds();
                locationsToDisplay.forEach(loc => {
                    bounds.extend([parseFloat(loc.latitude), parseFloat(loc.longitude)]);
                });
                if (bounds.isValid()) {
                    map.fitBounds(bounds, { padding: [50, 50] });
                }
            }
        }

        // document.addEventListener('DOMContentLoaded', () => {
        //     google.script.run.withSuccessHandler(loadStudentData).getStudentData();
        //   });

          // function loadStudentData(data) {
          //   const nameList = document.createElement("datalist");
          //   nameList.id = "studentNames";
          //   document.body.appendChild(nameList); // สร้าง datalist

          //   const nameInput = document.getElementById("studentHouseName");
          //   nameInput.setAttribute("list", "studentNames");

          //   const classSelect = document.getElementById("studentGrade");
          //   const classSet = new Set();

          //   data.forEach(student => {
          //     // เพิ่มชื่อเข้า datalist
          //     const option = document.createElement("option");
          //     option.value = student.name;
          //     nameList.appendChild(option);

          //     // เก็บชั้นเรียนที่ไม่ซ้ำ
          //     classSet.add(student.class);
          //   });

          //   // เติมตัวเลือกชั้นเรียนใน select
          //   Array.from(classSet).sort().forEach(className => {
          //     const option = document.createElement("option");
          //     option.value = className;
          //     option.textContent = className;
          //     classSelect.appendChild(option);
          //   });
          // }

          // function showLoader() {
          //   const loader = document.getElementById('loader-overlay');
          //   loader.style.display = 'flex';
          //   // reset opacity to 1 in case it was faded
          //   setTimeout(() => loader.style.opacity = '1', 10);
          // }

          // function hideLoader() {
          //   const loader = document.getElementById('loader-overlay');
          //   loader.style.opacity = '0';
          //   setTimeout(() => loader.style.display = 'none', 300); // wait for fade-out
          // }

//       function captureCamera() {
//         $('#camera').hide();
//         const geoErrorDiv = document.getElementById('geo-error');
        
        
//         if (!"mediaDevices" in navigator || !"getUserMedia" in navigator.mediaDevices) {
//           geoErrorDiv.style.display = 'block';
//           geoErrorDiv.textContent = "Camera API is not available in your browser";
//           return;
//         }
        
        // const video = document.querySelector("#video");
        // const btnPlay = document.querySelector("#btnPlay");
        // const btnPause = document.querySelector("#btnPause");
        // const btnScreenshot = document.querySelector("#btnScreenshot");
        // const btnChangeCamera = document.querySelector("#btnChangeCamera");
        // const screenshotsContainer = document.querySelector("#screenshots");
        // const canvas = document.querySelector("#canvas");
        // const devicesSelect = document.querySelector("#devicesSelect");
        
        
//         // กำหนดขนาดเฟรมของวีดีโอ
//         const constraints = {
//           video: {
//             width: {
//               min: 320,
//               ideal: 320,
//               max: 480,
//             },
//             height: {
//               min: 320,
//               ideal: 320,
//               max: 480,
//             },            
//           },
//           // audio: false,
//           // video: true
//         };

//         // ใช้กล้องหน้าเป็นค่าเริ่มต้น
//         let useFrontCamera = true;

//         // สตรีมวิดีโอปัจจุบัน
//         let videoStream;

//         // ควบคุม video stream]
//         // play
//         btnPlay.addEventListener("click", function () {
//           video.play();
//           // $('#btnPlay').hide()
//           // $('#btnPause').show()
//         });

//         // pause
//         btnPause.addEventListener("click", function () {
//           // video.pause();
//           stopVideoStream()
//           // $('#btnPlay').show()
//           // $('#btnPause').hide()
//         });

//         // switch camera
//         btnChangeCamera.addEventListener("click", function () {
//           useFrontCamera = !useFrontCamera;
//           initializeCamera();
//         });

//         // stop video stream
//         function stopVideoStream() {
//           if (videoStream) {
//             // videoStream.getTracks().forEach((track) => {
//             //   track.stop();
//             // });
//             videoStream.getVideoTracks()[0].stop();
//             video.src = '';
//           }
//         }

//         // เริ่มต้นเมื่อเปิดกล้อง
//         async function initializeCamera() {
//           stopVideoStream();
//           constraints.video.facingMode = useFrontCamera ? "user" : "environment";
//           // if (this.video.paused || this.video.ended) {
//           //     $('#btnPlay').show()
//           //     $('#btnPause').hide()
//           //   }
//           try {
//             videoStream = await navigator.mediaDevices.getUserMedia(constraints);
//             // window.localStream = videoStream;
//             video.srcObject = videoStream;
//             video: true
//           } catch (err) {
//             geoErrorDiv.style.display = 'block';
//             geoErrorDiv.textContent = "Could not access the camera " + err;
//           }
//            //Capture Video
//           // captureVideoButton.onclick = function() {
//             //  videoStream = await navigator.mediaDevices.getUserMedia(constraints)
//             // .then(stream => {
//             //   window.localStream = stream;
//             //   video.srcObject = stream;
//             //   // audio.srcObject = stream;
//             // })
//             // .catch((err) => {
//             //   geoErrorDiv.style.display = 'block';
//             //   geoErrorDiv.textContent = "Could not access the camera";
//             //   console.log(err);
//             // });
//           // };
//           // Select the video element
// // const video = document.getElementById('live-stream');

// // // Check if the browser supports the MediaDevices API
// // if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
// //     // Request access to the user's camera
// //     navigator.mediaDevices.getUserMedia({ video: true })
// //     .then((stream) => {
// //         // Set the video source to the camera stream
// //         video.srcObject = stream;
// //     })
// //     .catch((error) => {
// //         console.error("Error accessing the camera: ", error);
// //     });
// // } else {
// //     console.log("getUserMedia is not supported in this browser.");
// // }
//         }

//         initializeCamera();
//       };

      function captureCamera() {
        $('#camera').hide();
        const geoErrorDiv = document.getElementById('geo-error');
        const video = document.querySelector("#video");
        const btnPlay = document.querySelector("#btnPlay");
        const btnPause = document.querySelector("#btnPause");
        const btnChangeCamera = document.querySelector("#btnChangeCamera");
        let useFrontCamera = true;
        let videoStream;
        let inactivityTimer;
            video.style.width = document.width + 'px';
            video.style.height = document.height + 'px';
            video.setAttribute('autoplay', '');
            video.setAttribute('muted', '');
            video.setAttribute('playsinline', '');

        // ฟังก์ชันรีเซ็ต Timer
        function resetInactivityTimer() {
          clearTimeout(inactivityTimer);
          inactivityTimer = setTimeout(() => {
            console.log("No activity detected. Stopping camera...");
            stopVideoStream();
            // (Optional) แสดงข้อความหรือ UI ว่ากล้องถูกปิด
          }, 20000); // 30 วินาที
        }

        // ฟังก์ชันหยุดสตรีมกล้อง
        function stopVideoStream() {
          if (videoStream) {
            videoStream.getTracks().forEach(track => track.stop());
            video.srcObject = null;
            clearTimeout(inactivityTimer);
          }
        }

        // function stopVideoStream() {
        //   if (videoStream) {
        //     videoStream.getTracks().forEach(track => track.stop());
        //     video.srcObject = null;
        //   }
        // }

        async function initializeCamera() {
          stopVideoStream();

          if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            geoErrorDiv.style.display = 'block';
            geoErrorDiv.textContent = "getUserMedia not supported in this browser.";
            return;
          }

          try {
            const hasCamera = await checkCameraDevices();
            if (!hasCamera) return;

            const constraints = {
              video: {
                facingMode: useFrontCamera ? "user" : "environment",
                width: { ideal: 600 },
                height: { ideal: 600 }
              }
            };

            videoStream = await navigator.mediaDevices.getUserMedia(constraints);
            video.srcObject = videoStream;
            resetInactivityTimer(); // เริ่ม Timer เมื่อกล้องเปิด
          } catch (err) {
            geoErrorDiv.style.display = 'block';
            if (err.name === "NotAllowedError" || err.name === "PermissionDeniedError") {
              geoErrorDiv.textContent = "Permission denied. Please allow camera access and refresh the page.";
            } else if (err.name === "NotReadableError") {
              geoErrorDiv.textContent = "Camera is in use or not accessible. Close other apps and try again.";
            } else if (err.name === "AbortError") {
              geoErrorDiv.textContent = "Camera startup was aborted. Try again or restart your device.";
            } else if (err.name === "OverconstrainedError") {
              geoErrorDiv.textContent = "Camera settings not supported. Trying default settings...";
              try {
                videoStream = await navigator.mediaDevices.getUserMedia({ video: true });
                video.srcObject = videoStream;
              } catch (err2) {
                geoErrorDiv.textContent += "\n" + err2.message;
              }
            } else {
              geoErrorDiv.textContent = "Could not access the camera: " + err.message;
            }
            console.error("Camera error:", err);
          }
        }

        async function checkCameraDevices() {
          try {
            const devices = await navigator.mediaDevices.enumerateDevices();
            const cameras = devices.filter(device => device.kind === 'videoinput');
            if (cameras.length === 0) {
              geoErrorDiv.style.display = 'block';
              geoErrorDiv.textContent = "No camera devices found.";
              return false;
            }
            return true;
          } catch (err) {
            geoErrorDiv.style.display = 'block';
            geoErrorDiv.textContent = "Could not check camera devices: " + err;
            return false;
          }
        }
        // ตรวจจับการเคลื่อนไหว
        document.addEventListener('mousemove', resetInactivityTimer);
        document.addEventListener('keydown', resetInactivityTimer);
        document.addEventListener('click', resetInactivityTimer);

        // ปุ่มควบคุม
        btnPlay.addEventListener("click", function() {
          // video.play();
          // resetInactivityTimer();          
          console.log(videoStream);
          if (videoStream.active == false) {
            initializeCamera();
          }
        });

        // btnPlay.addEventListener("click", function() {
        //   video.play();
        // });

        btnPause.addEventListener("click", stopVideoStream);

        btnChangeCamera.addEventListener("click", function() {
          useFrontCamera = !useFrontCamera;
          initializeCamera();
        });

        initializeCamera();
      }
      </script>


      <script type="text/javascript" src="JavaScript.js"></script>
      <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/bs5-lightbox@1.8.5/dist/index.bundle.min.js"></script>
      <!-- <style>
        .datepicker thead tr:first-child th:hover, .datepicker tfoot tr:first-child th:hover {
            background: #4d90fe;
        }
      </style> -->

    </body>
</html>
