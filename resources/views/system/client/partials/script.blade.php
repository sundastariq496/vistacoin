  <!-- Right Panel -->
  <script src="{{asset('assets/vendor/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('assets/vendor/datatables.net-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
    <script src="{{asset('assets/vendor/datatables.net-buttons/js/dataTables.buttons.min.js')}}"></script>
    <script src="{{asset('assets/vendor/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js')}}"></script>
    <script src="{{asset('assets/vendor/jszip/dist/jszip.min.js')}}"></script>
    <script src="{{asset('assets/vendor/pdfmake/build/pdfmake.min.js')}}"></script>
    <script src="{{asset('assets/vendor/pdfmake/build/vfs_fonts.js')}}"></script>
    <script src="{{asset('assets/vendor/datatables.net-buttons/js/buttons.html5.min.js')}}"></script>
    <script src="{{asset('assets/vendor/datatables.net-buttons/js/buttons.print.min.js')}}"></script>
    <script src="{{asset('assets/vendor/datatables.net-buttons/js/buttons.colVis.min.js')}}"></script>
    <script src="{{asset('assets/js/init-scripts/data-table/datatables-init.js')}}"></script>


    <script src="{{asset('assets/vendor/jquery/dist/jquery.min.js')}}"></script>
    <script src="{{asset('assets/vendor/popper.js/dist/umd/popper.min.js')}}"></script>
    <script src="{{asset('assets/vendor/bootstrap/dist/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('assets/js/main1.js')}}"></script>
    <script src="{{asset('assets/vendor/chart.js/dist/Chart.bundle.min.js')}}"></script>
    <script src="{{asset('assets/js/dashboard.js')}}"></script>
    <script src="{{asset('assets/js/widgets.js')}}"></script>
    <script src="{{asset('assets/vendor/jqvmap/dist/jquery.vmap.min.js')}}"></script>
    <script src="{{asset('assets/vendor/jqvmap/examples/js/jquery.vmap.sampledata.js')}}"></script>
    <script src="{{asset('assets/vendor/jqvmap/dist/maps/jquery.vmap.world.js')}}"></script>

<script>

    $(document).ready(function() {
        
        $(document).on('change', '#change_picture', function() {
            
            var property = document.getElementById('change_picture').files[0];
            var image_name = property.name;
            var image_ext = image_name.split(".").pop().toLowerCase();
            var image_size = property.size;

            if(jQuery.inArray(image_ext, ['gif','png','jpg','jpeg','svg']) == -1) {
                alert('Invalid Image File');
                return;
            }
            else if(image_size > 2000000) {
                alert('Image File Size is too big, please select an image less than 2MB');
                return;
            } else {
  
                var form_data = new FormData();
                form_data.append("file", property);

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    url: '/profile/image/upload',
                    method: "POST",
                    data: form_data,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function(){
                        $("#uploaded_image").html("<div class='loader-wrapper py-3'><i class='la la-circle-o-notch spinner'></i><br/>Image Uploading ...</div>");
                    },
                    success: function(data){
                        // $(".loader-wrapper-small").hide();
                        // $("#uploaded_image").show();
                        $("#uploaded_image").html(data);
                        toastr.success('Image uploaded successfully.', '{{__('global.site_title')}} Says', {"hideDuration": 500, positionClass: 'toast-top-right'});
                    }
                });
            }
        });

        $("#citizenship").change(function() {
            var data = $(this).find("option:selected").val();
            if(data == 1) {
                $("#ssn_kyc").removeClass('d-none');
            } else {
                $("#ssn_kyc").addClass('d-none');
            }
        });
    });

</script>