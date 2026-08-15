</div>
    <footer class="footer">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 footer-copyright text-center">
                    <p class="mb-0">Copyright <?php echo date('Y')?> © Socdo theme by pvs5011  </p>
                </div>
            </div>
        </div>
    </footer>
</div>
</div>
<!-- latest jquery-->
<!-- Bootstrap js-->
<script src="assets/js/bootstrap/bootstrap.bundle.min.js"></script>
<!-- feather icon js-->
<script src="assets/js/icons/feather-icon/feather.min.js"></script>
<script src="assets/js/icons/feather-icon/feather-icon.js"></script>
<!-- scrollbar js-->
<script src="assets/js/scrollbar/simplebar.js"></script>
<script src="assets/js/scrollbar/custom.js"></script>
<!-- Sidebar jquery-->
<script src="assets/js/config.js"></script>
<!-- Plugins JS start-->
<script src="assets/js/sidebar-menu.js"></script>
<script src="assets/js/sidebar-pin.js"></script>
<script src="assets/js/clock.js"></script>
<script src="assets/js/slick/slick.min.js"></script>
<script src="assets/js/slick/slick.js"></script>
<script src="assets/js/header-slick.js"></script>
<script src="assets/js/dashboard/default.js"></script>
<script src="assets/js/tagsinput/bootstrap-tagsinput.min.js"></script>
<link rel="stylesheet" href="assets/js/tagsinput/bootstrap-tagsinput.css">
<script src="assets/js/tagsinput/bootstrap-tagsinput-angular.js"></script>
<script src="assets/js/select2/select2.full.min.js"></script>
<script src="assets/js/datetimepicker/jquery.datetimepicker.full.min.js"></script>
<script src="assets/js/typeahead/handlebars.js"></script>
<script src="assets/js/typeahead/typeahead.bundle.js"></script>
<!--script src="assets/js/typeahead/typeahead.custom.js"></script-->
<script src="assets/js/typeahead-search/handlebars.js"></script>
<script src="assets/js/typeahead-search/typeahead-custom.js"></script>
<script src="assets/js/height-equal.js"></script>
<script src="assets/js/animation/wow/wow.min.js"></script>
<script src="assets/js/tinymce/tinymce.min.js"></script>
<script src="assets/js/script.js"></script>
<!--script src="assets/js/theme-customizer/customizer.js"></script-->
<script>new WOW().init();
    
    
    

    
    
    
    
    $('.tagsinputx').tagsinput({
trimValue: true
});

	jQuery(document).ready(function() {
    
    
    
    
    
        tinymce.init({
            selector:'.editor',  // change this value according to your HTML
            language: 'vi_VN',
            entity_encoding : 'raw',
            images_upload_base_path: '/some/basepath',
            images_upload_credentials: true,
            images_upload_handler: function (blobInfo, success, failure) {
                var xhr, formData;
                
                xhr = new XMLHttpRequest();
                xhr.withCredentials = false;
                xhr.open('POST', 'source/uploads.php');
                
                xhr.onload = function() {
                    var json;
                    
                    if (xhr.status != 200) {
                        failure('HTTP Error: ' + xhr.status);
                        return;
                    }
                    
                    json = JSON.parse(xhr.responseText);
                    
                    if (!json || typeof json.location != 'string') {
                        failure('Invalid JSON: ' + xhr.responseText);
                        return;
                    }
                    
                    success(json.location);
                };
                
                formData = new FormData();
                formData.append('file', blobInfo.blob(), blobInfo.filename());
                
                xhr.send(formData);
            },
            fontsize_formats: "8pt 9pt 10pt 11pt 12pt 14pt 18pt 24pt 30pt 36pt 48pt 60pt 72pt 96pt",
            theme: 'modern',
            plugins: 'autoresize print preview searchreplace autolink directionality visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists textcolor wordcount imagetools contextmenu colorpicker textpattern help code',
            toolbar1: 'fontselect fontsizeselect formatselect | bold italic strikethrough forecolor backcolor | link | alignleft aligncenter alignright alignjustify  | numlist bullist outdent indent  | removeformat | fullscreen',
            image_advtab: true,
            
            theme_advanced_buttons3_add : "fullscreen",
            fullscreen_new_window : true,
            fullscreen_settings : {
                theme_advanced_path_location : "top"
            },
            
            statusbar: false,
            setup: function (editor) {
                editor.on('change', function () {
                    editor.save();
                });
            },
            
        });
    });
    
</script>
</body>
</html>                    