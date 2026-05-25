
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
<div id="gal-lightbox" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" style="width:95vw;max-width:95vw;margin:2vh auto;">
        <div class="modal-content" style="background:#111;border:none;border-radius:4px;position:relative;">
            <!-- Schließen-Button absolut positioniert — funktioniert in BS3/BS4/BS5 -->
            <button id="gal-lb-close" type="button" style="position:absolute;top:8px;right:10px;z-index:10;background:rgba(0,0,0,.5);border:none;color:#fff;font-size:28px;line-height:1;padding:0 8px 2px;border-radius:3px;cursor:pointer;opacity:.85;">&times;</button>
            <!-- Bild -->
            <div style="padding:0;text-align:center;background:#000;line-height:0;border-radius:4px 4px 0 0;overflow:hidden;">
                <img id="gal-lb-img" src="" alt="" style="max-width:100%;max-height:calc(90vh - 60px);width:auto;object-fit:contain;display:block;margin:0 auto;">
            </div>
            <!-- Footer: Navigation + Titel + Zähler -->
            <div style="padding:8px 12px;display:flex;align-items:center;justify-content:space-between;gap:8px;">
                <button id="gal-lb-prev" class="btn btn-sm <% btn_secondary %>">&laquo;</button>
                <span style="color:#aaa;font-size:12px;flex:1;text-align:center;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                    <span id="gal-lb-title"></span>&ensp;<span id="gal-lb-counter" style="opacity:.6;"></span>
                </span>
                <button id="gal-lb-next" class="btn btn-sm <% btn_secondary %>">&raquo;</button>
            </div>
        </div>
    </div>
</div>
