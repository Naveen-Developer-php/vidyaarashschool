 <!-- jQuery library js -->
 <script src="{{asset('public/assets/js/lib/jquery-3.7.1.min.js')}}"></script>
  <!-- Bootstrap js -->
  <script src="{{asset('public/assets/js/lib/bootstrap.bundle.min.js')}}"></script>
  <!-- Apex Chart js -->
  <script src="{{asset('public/assets/js/lib/apexcharts.min.js')}}"></script>
  <!-- Data Table js -->
  <script src="{{asset('public/assets/js/lib/dataTables.min.js')}}"></script>
  <!-- Iconify Font js -->
  <script src="{{asset('public/assets/js/lib/iconify-icon.min.js')}}"></script>
  <!-- jQuery UI js -->
  <script src="{{asset('public/assets/js/lib/jquery-ui.min.js')}}"></script>
  <!-- Vector Map js -->
  <script src="{{asset('public/assets/js/lib/jquery-jvectormap-2.0.5.min.js')}}"></script>
  <script src="{{asset('public/assets/js/lib/jquery-jvectormap-world-mill-en.js')}}"></script>
  <!-- Popup js -->
  <script src="{{asset('public/assets/js/lib/magnifc-popup.min.js')}}"></script>
  <!-- Slick Slider js -->
  <script src="{{asset('public/assets/js/lib/slick.min.js')}}"></script>
  <!-- main js -->
  
  <script src="{{asset('public/assets/js/homeOneChart.js')}}"></script>

  <script src="{{asset('public/assets/js/editor.highlighted.min.js')}}"></script>
<script src="{{asset('public/assets/js/editor.quill.js')}}"></script>
<script src="{{asset('public/assets/js/editor.katex.min.js')}}"></script>
<script src="{{asset('public/assets/js/app.js')}}"></script>

<script src="{{asset('public/assets/js/full-calendar.js')}}"></script>
<script src="{{asset('public/assets/js/flatpickr.js')}}"></script>

<script>
  let table = new DataTable('#dataTable');
</script>

<script>
    // Flat pickr or date picker js 
    function getDatePicker (receiveID) {
        flatpickr(receiveID, {
            enableTime: true,
            dateFormat: "d/m/Y H:i",
        });
    }
    getDatePicker('#startDate'); 
    getDatePicker('#endDate');

    getDatePicker('#editstartDate'); 
    getDatePicker('#editendDate');

</script>

  <script>
  function printInvoice() {
      var printContents = document.getElementById('invoice').innerHTML;
      var originalContents = document.body.innerHTML;

      document.body.innerHTML = printContents;

      window.print();

      document.body.innerHTML = originalContents;
  }
</script> 

<script>
  function printInvoice1() {
      var printContents = document.getElementById('invoice1').innerHTML;
      var originalContents = document.body.innerHTML;

      document.body.innerHTML = printContents;

      window.print();

      document.body.innerHTML = originalContents;
  }
</script> 
<script>
    // ================== Password Show Hide Js Start ==========
    function initializePasswordToggle(toggleSelector) {
        $(toggleSelector).on('click', function() {
            $(this).toggleClass("ri-eye-off-line");
            var input = $($(this).attr("data-toggle"));
            if (input.attr("type") === "password") {
                input.attr("type", "text");
            } else {
                input.attr("type", "password");
            }
        });
    }

    // Call the function for all password toggle buttons
    initializePasswordToggle('.toggle-password');
    initializePasswordToggle('.toggle-password1');
    initializePasswordToggle('.toggle-password2');
    // ========================= Password Show Hide Js End ===========================
</script>


<!-- //show store image styles -->
 <style>
    .thumbnail-images-container {
                display: flex;
                flex-wrap: wrap;
                gap: 10px; /* Space between images */
            }

            .thumbnail-image {
                width: 200px; /* Set the width */
                height: 200px; /* Set the height */
                object-fit: cover; /* Maintain aspect ratio, cover the given dimension */
            }

            .gallery-image {
    width: 100px; /* Fixed width */
    height: 100px; /* Fixed height */
    object-fit: cover; /* Ensures the image scales proportionally */
    border: 1px solid #ccc; /* Optional border */
    border-radius: 5px; /* Optional rounded corners */
}
 </style>

 <!-- //imgaes add preview script and uploaded -->
 <script>
    const thumbnailInput = document.getElementById('upload-file');
    const thumbnailPreview = document.querySelector('.uploaded-img');
    const thumbnailImg = document.getElementById('uploaded-img__preview');
    const removeButton = document.querySelector('.uploaded-img__remove');

    thumbnailInput.addEventListener('change', (event) => {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                thumbnailImg.src = e.target.result;
                thumbnailPreview.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        }
    });

    removeButton.addEventListener('click', () => {
        thumbnailInput.value = '';
        thumbnailPreview.classList.add('d-none');
        thumbnailImg.src = '';
    });
</script>
<script>
    const multipleInput = document.getElementById('upload-file-multiple');
    const uploadedImgsContainer = document.querySelector('.uploaded-imgs-container');

    multipleInput.addEventListener('change', (event) => {
        uploadedImgsContainer.innerHTML = ''; // Clear previous previews
        const files = event.target.files;

        Array.from(files).forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function (e) {
                const imgWrapper = document.createElement('div');
                imgWrapper.className = 'position-relative h-120-px w-120-px border input-form-light radius-8 overflow-hidden border-dashed bg-neutral-50';
                imgWrapper.innerHTML = `
                    <button type="button" class="uploaded-img__remove position-absolute top-0 end-0 z-1 text-2xxl line-height-1 me-8 mt-8 d-flex" data-index="${index}">
                        <iconify-icon icon="radix-icons:cross-2" class="text-xl text-danger-600"></iconify-icon>
                    </button>
                    <img class="w-100 h-100 object-fit-cover" src="${e.target.result}" alt="image">
                `;
                uploadedImgsContainer.appendChild(imgWrapper);

                imgWrapper.querySelector('.uploaded-img__remove').addEventListener('click', () => {
                    imgWrapper.remove();
                    // Remove file from the input
                    const newFileList = Array.from(files).filter((_, i) => i !== index);
                    const dataTransfer = new DataTransfer();
                    newFileList.forEach(file => dataTransfer.items.add(file));
                    multipleInput.files = dataTransfer.files;
                });
            };
            reader.readAsDataURL(file);
        });
    });
</script>


<!-- displayed images are remove in gallery option script -->
<script>
    function removeImage(galleryId, imagePath) {
        if (confirm("Are you sure you want to remove this image?")) {
            fetch(`/gallery/remove-image`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ galleryId, imagePath })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert("Image removed successfully!");
                    location.reload(); // Reload to update the gallery view
                } else {
                    alert("Failed to remove the image. Please try again.");
                }
            })
            .catch(error => console.error("Error:", error));
        }
    }
</script>


<!-- displayed images are remove in Events option script -->
<script>
    function removeImage(eventId, imagePath) {
        if (confirm("Are you sure you want to remove this image?")) {
            fetch(`/event/remove-image`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ eventId, imagePath })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert("Image removed successfully!");
                    location.reload(); // Reload to update the gallery view
                } else {
                    alert("Failed to remove the image. Please try again.");
                }
            })
            .catch(error => console.error("Error:", error));
        }
    }
</script>












