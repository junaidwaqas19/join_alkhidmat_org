$(document).ready(function(){
    var timeDelay=1500;
    var search_div = ".search-record";
      $(document).on('click','#btn-more',function(){
          var value = $(this).data('id');
          let timer;
          console.log(value);
          $("#btn-more").html("Loading....");

          $.ajax({
              url : 'loadmoredata',
              method : "post",
              data : {"_token": $('meta[name="csrf-token"]').attr('content'),"value":value},
              dataType : "text",
              success : function (data)
              {
                      console.log(data);
                  if(data != '')
                  {
                  $('#remove-row').remove();
                  clearTimeout(timer);
                      timer=  setTimeout(function(){

                          $('#load-data').append(data);

                              },timeDelay);




                  }
              else
                  {

                          $('#remove-row').hide();
                          Swal.fire(
                                              'Alert!',
                                              'All Result Show No More Found.',
                                              'error'
                                            )



                  }
          }
          });
          });
  });
