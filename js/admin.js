jQuery(document).ready(function($){
    console.log('admin');
    $('.button-link.editinline').click(function(){
        let stock = $(this).parents('tr').find('td.is_in_stock mark');
        if(stock.length){
            stock = stock.attr('class');
            let id = $(this).parents('tr').attr('id');
            id = id.replace('post','edit');
            setTimeout(function(){
                $('#' + id).find('select.stock_status').val(stock);
                console.log(1, stock);
            }, 500);
        }
    });
});
