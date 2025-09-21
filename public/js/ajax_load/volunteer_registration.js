$(document).ready(function(e){
    $('#volunteer_detail').on('submit', function(e){
              e.preventDefault();
              var form = this;
              console.log(form);
              $.ajax({
                  url:$(form).attr('action'),
                  method:$(form).attr('method'),
                  data:new FormData(form),
                  processData:false,
                  dataType:'JSON',
                  contentType:false,
                  beforeSend:function(){
                      $(form).find('span .modal-error-text').text('');
                  },
                  success:function(data){
                     console.log(data);
                      if(data.code == 0){
                          $.each(data.error, function(prefix,val){
                              $(form).find('span.'+prefix+'_error').text(val[0]);
                          });
                      }else{


                          //$('.alert-success').append('<strong><li>''</li></strong>');

                                      $(form)[0].reset();
                                      $('#closeModal').click();
                                      Swal.fire(
                                          'Registered Successfully!',
                                          'Thank you for registration for further updates please check your email.',
                                          'success'
                                        )
                      }
                  }
        });
});
});
