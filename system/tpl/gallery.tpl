
    <!-- Page Content -->
    <div class="container">
	
		<!-- Page Heading/Breadcrumbs -->
		<h1 class="mt-4 mb-3"><i class="fa fa-picture-o"></i> Galerie <% messages %></h1>

		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="./">Home</a></li>
			<% breadcrumb_navigation %>
		</ol>
		<div class="row" style="margin-top:20px;">
		<% thumbnails %>
		</div>
		<div class="row text-center">
            <div class="col-lg-12">
                <ul class="pagination">
				<% page_navigation %>
				</ul>
            </div>
        </div>
    </div>

<script src="js/gallery.js" defer></script>

<!-- Lightbox Modal -->
<div id="gal-lightbox" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" style="width:95vw;max-width:95vw;margin:2vh auto;">
        <div class="modal-content" style="background:#111;border:none;border-radius:4px;">
            <div class="modal-header" style="border:none;padding:8px 12px;display:flex;justify-content:space-between;align-items:center;">
                <span id="gal-lb-title" style="color:#ccc;font-size:13px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:80%;"></span>
                <button type="button" class="close" data-dismiss="modal" style="color:#fff;opacity:.8;font-size:28px;margin:0;flex-shrink:0;">&times;</button>
            </div>
            <div class="modal-body" style="padding:0;text-align:center;background:#000;line-height:0;">
                <img id="gal-lb-img" src="" alt="" style="max-width:100%;max-height:calc(92vh - 110px);width:auto;object-fit:contain;">
            </div>
            <div class="modal-footer" style="border:none;padding:8px;text-align:center;justify-content:center;">
                <button id="gal-lb-prev" class="btn btn-sm <% btn_secondary %>">&laquo; Zurück</button>
                <span id="gal-lb-counter" style="color:#aaa;margin:0 12px;font-size:13px;"></span>
                <button id="gal-lb-next" class="btn btn-sm <% btn_secondary %>">Weiter &raquo;</button>
            </div>
        </div>
    </div>
</div>
