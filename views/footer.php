   </div>
   </div>
   </body>

   </html>
   <!-- JavaScript for Bootstrap Validation -->
   <script>
       (function() {
           'use strict';

           // Get all forms with Bootstrap validation
           const forms = document.querySelectorAll('.needs-validation');

           // Apply validation to each form
           Array.from(forms).forEach(function(form) {
               form.addEventListener('submit', function(event) {

                   if (!form.checkValidity()) {
                       event.preventDefault();
                       event.stopPropagation();
                   }

                   form.classList.add('was-validated');

               }, false);
           });

       })();
   </script>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

   <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
   <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
   <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
   <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
   <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
   <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

   <script>
       $(document).ready(function() {
           $('table.data-table').each(function() {
               $(this).DataTable({
                   dom: 'BlSfrtip',
                   buttons: [{
                       extend: 'excelHtml5',
                       text: '<i class="bi bi-file-earmark-excel me-1"></i>Export to Excel',
                       className: 'btn btn-success btn-sm',
                       title: ''
                   }],
                   pageLength: 10,
                   lengthMenu: [10, 25, 50, 100],
                   columnDefs: [{
                       orderable: false,
                       targets: -1
                   }]
               });
           });
       });
   </script>