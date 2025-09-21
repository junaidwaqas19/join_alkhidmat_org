$('body').on('click','.btn_download',function(){
    var btn_id =$(this).attr('id');
    var counts = $('#download_value').text();
    console.log(counts);
    let timer;
    var timeDelay=1500;
    download();
    $.ajax({
        url : '/CountDownloads',
        method : "Get",
        data : {id:btn_id, counts:counts},
        dataType : "json",
        success : function (data){
                console.log(data);
         clearTimeout(timer);
            timer=  setTimeout(function(){
                $('#download_value').html(data);
                $('#download_value').text(data.downloads_counts
);
                    },timeDelay);
             }
});

});

function download() {
    const image = canvas.toDataURL();
    const link = document.createElement("a");
    link.href = image;
    link.download = "image.png";
    link.click();
}
