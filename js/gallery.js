/**
 * Gallery Lightbox
 * Copyright (C) 2026 Andreas P. <https://nfsmw15.de>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
$(function(){
    var imgs = [];
    $('a[rel^="lightbox"]').each(function(){
        imgs.push({src:$(this).attr('href'), title:$(this).attr('title')||''});
    });
    var cur = 0;
    function show(i){
        cur = i;
        $('#gal-lb-img').attr('src', imgs[i].src);
        $('#gal-lb-title').text(imgs[i].title);
        $('#gal-lb-counter').text((i+1)+' / '+imgs.length);
        $('#gal-lb-prev').prop('disabled', i===0);
        $('#gal-lb-next').prop('disabled', i===imgs.length-1);
    }
    $('a[rel^="lightbox"]').not('.hidden').on('click', function(e){
        e.preventDefault();
        var src = $(this).attr('href');
        var idx = imgs.findIndex(function(x){return x.src===src;});
        show(idx < 0 ? 0 : idx);
        $('#gal-lightbox').modal('show');
    });
    $('#gal-lb-prev').on('click', function(){ if(cur>0) show(cur-1); });
    $('#gal-lb-next').on('click', function(){ if(cur<imgs.length-1) show(cur+1); });
    $(document).on('keydown', function(e){
        if(!$('#gal-lightbox').hasClass('in')) return;
        if(e.key==='ArrowLeft') $('#gal-lb-prev').click();
        if(e.key==='ArrowRight') $('#gal-lb-next').click();
        if(e.key==='Escape') $('#gal-lightbox').modal('hide');
    });
});
