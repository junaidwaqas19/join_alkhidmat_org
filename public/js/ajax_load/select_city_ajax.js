
    var j = jQuery.noConflict();
    $(document).ready(function(){
    $('#sub-subcategory,select[name="province_name"]').on('change', function() {
            var province = $(this).val();
            console.log(province);

            if(province) {
                $.ajax({url: "/citi_list/"+province,
                    type: "GET",
                    dataType: "JSON",
                    success:function(data) {
                        console.log(data.citis_list);

                        $('select[name="city_name"]').empty();
                        $('select[name="city_name"]').append('<option value="">Select City Name</option>')
                        $.each(data.citis_list, function(key, value) {
                                console.log(value.id);

                            $('select[name="city_name"]').append('<option name="city_name[]" value="'+ value['id'] +'">'+ value['city_name'] +'</option>');
                        });


                    }
                });
            }else{
                $('select[name="city_name]').empty();
            }
    });





});

