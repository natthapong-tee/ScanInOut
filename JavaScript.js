
  // let admin =  "";
  // console.log("🚀 ~ admin=",admin)

  //Create a dataTable when starting the app.
  window.addEventListener("load", functionInit, true); 

  // เรียกใช้ฟังก์ชันนี้หลังจากที่ DOM โหลดเสร็จ
// document.addEventListener('DOMContentLoaded', function() {
//     setupCheckboxListeners();
//     // สร้างฟอร์มหรือทำงานอื่นๆ ที่จำเป็น
//     // createForms('formsContainer', arraySupervisor, arrayDocuments);
// });
  
  //INITIALIZE FUNCTIONS ONLOAD
  async function functionInit(){  
    await setPermission();
    // await updatelatlon();
    // await createDropdown();
    // await google.script.run.withSuccessHandler(selectFg).getDropdownList("PRICELIST2024!B2:C");   
    loadingStart()
    loadSelect2()
  };

  /**  OTHER HELPERS FUNCTIONS */

  //Loading screen
  function loadingStart(){
    $('#loading').removeClass('invisible');
  }

  function loadingEnd(){
    $('#loading').addClass('invisible');   
  }

  function loadSelect2(){
        //select2 Control the event of a button click
    $( '.select-field' ).select2( {
        theme: 'bootstrap-5',
        //dropdownCssClass: "ui-widget ui-jqdialog mycustomclass"
        //dropdownCssClass: "mycustomclass",
        //minimumResultsForSearch: Infinity
    });
    $( '.searchClear' ).select2( {
        theme: 'bootstrap-5',
        allowClear: true,
        tags: true,
    });
    $( '.hideSearchClear' ).select2( {
        theme: 'bootstrap-5',
        minimumResultsForSearch: Infinity,
        allowClear: true
    });
    $( '.hide-search' ).select2( {
        theme: 'bootstrap-5',
        minimumResultsForSearch: Infinity,
        //allowClear: true
    });
    $( '.mutiselect' ).select2( {
        theme: 'bootstrap-5',
        minimumResultsForSearch: Infinity,
        multiple:true,
        //allowClear: true
    });
    loadingEnd()
  }
  async function updatelatlon(){
    try {
          // const { lat, lon } = await getLocation();
          const result = await callApi('updatelatlon', {userId: empID, fullName: userNameEmp, areaLoc: customerShop } );
          console.log(result);
          if (result.success && result.user !="null") {
              localStorage.clear();
                console.log("🚀 ~ sessionEmp=",empID,userNameEmp,depEmp,levelEmp,ageWorkEmp,imgEmp,isoEmp,sectorEmp,sbuEmp,customerShop,latlon);

              localStorage.setItem("empIDLogin", result.user[0]);
              empID = localStorage.getItem("empIDLogin");
              localStorage.setItem("userNameLogin", result.user[1]);
              userNameEmp = localStorage.getItem("userNameLogin");
              localStorage.setItem("ageWorkLogin", result.user[2]);
              ageWorkEmp = localStorage.getItem("ageWorkLogin");
              localStorage.setItem("depLogin", result.user[3]);
              depEmp = localStorage.getItem("depLogin");
              localStorage.setItem("levelLogin", result.user[4]);
              levelEmp = localStorage.getItem("levelLogin");
              localStorage.setItem("imgLogin", result.user[5]);
              imgEmp = localStorage.getItem("imgLogin");
              localStorage.setItem("iso", result.user[6]);
              isoEmp = localStorage.getItem("iso");
              localStorage.setItem("sectorLogin", result.user[7]);
              sectorEmp = localStorage.getItem("sectorLogin");
              localStorage.setItem("customerShop", result.user[8]);
              customerShop = localStorage.getItem("customerShop");
              localStorage.setItem("latlon", result.user[9]);
              latlon = localStorage.getItem("latlon");
                console.log("🚀 ~ sessionEmp=",empID,userNameEmp,depEmp,levelEmp,ageWorkEmp,imgEmp,isoEmp,sectorEmp,sbuEmp,customerShop,latlon);

              // setPermission();
              getCurrentLocation();
              loadingEnd();
          } else { 
              loadingEnd();
              $(".login").show();
              $('#formLogin')[0].reset();
              //$('#formLogin').hide();
              //$('#staticBackdrop').modal('hide');
              Swal.fire({
                //position:'top',
                icon: 'error',
                title: 'ล็อคอินไม่สำเร็จ',
                text: "ชื่อผู้ใช้ หรือ รหัสผ่านไม่ถูกต้อง!! หรือ ไม่มีสิทธิ์เข้าถึง",
                showConfirmButton: false,
                timer:3000,
              });  
              //$('#staticBackdrop').modal('show');
              setTimeout(function() {$('#staticBackdrop').modal('show');},3000); 
          }
      } catch (error) { 
        showToast(error.message, false); document.getElementById('geo-error').textContent = error.message; document.getElementById('geo-error').style.display = 'block';
      }
  }
  
  $(document).ready(function() { 
    // Logout
    $(".logout").click(function(){
      // loadingStart();
      $(".logout, .loginName").hide();
      $(".login").show();
      // resetForm()
      localStorage.clear();
      depEmp = ""
      empID = ""
      isoEmp = ""
      userNameEmp= ""
      levelEmp= ""
      ageWorkEmp= ""
      imgEmp= ""
      sectorEmp= ""
      customerShop= ""
      latlon= ""
      $('#formLogin')[0].reset();
      $('#staticBackdrop').modal('show');
    });
   
    // $('#dataProspect tbody').on('dblclick', 'tr', function () {
    //   let table = $('#dataProspect').DataTable();
    //   var data = table.row( this ).data();
    //   alert( 'You clicked on '+data[0]+'\'s row' );
    // });
    // $(document).on("dblclick", "#myTable tr", function () {
    //     //code here
    // }); 

  });

