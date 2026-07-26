 /**
 * Admin Panel - Main JavaScript
 * School CMS Admin Panel Scripts
 */

$(document).ready(function() {
    
    // ============================================
    // 1. SIDEBAR TOGGLE (Mobile Responsive)
    // ============================================
    $('#sidebarToggle').on('click', function() {
        $('#sidebar').toggleClass('open');
    });

    // Close sidebar when clicking outside on mobile
    $(document).on('click', function(e) {
        if ($(window).width() <= 992) {
            if (!$(e.target).closest('#sidebar').length && !$(e.target).closest('#sidebarToggle').length) {
                $('#sidebar').removeClass('open');
            }
        }
    });


    // ============================================
    // 2. DATA TABLE (For all listing pages)
    // ============================================
    if ($.fn.DataTable) {
        $('.datatable').DataTable({
            language: {
                search: "Search:",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                infoEmpty: "No entries found",
                infoFiltered: "(filtered from _MAX_ total entries)",
                zeroRecords: "No matching records found"
            },
            pageLength: 25,
            responsive: true,
            order: [[0, 'desc']]
        });
    }


    // ============================================
    // 3. DELETE CONFIRMATION (Sweet Alert)
    // ============================================
    $(document).on('click', '.delete-btn', function(e) {
        e.preventDefault();
        var url = $(this).attr('href');
        var title = $(this).data('title') || 'Are you sure?';
        var text = $(this).data('text') || 'This action cannot be undone!';
        
        if (confirm(title + '\n\n' + text)) {
            window.location.href = url;
        }
    });


    // ============================================
    // 4. FORM VALIDATION
    // ============================================
    $('.validate-form').on('submit', function(e) {
        var valid = true;
        $(this).find('.required').each(function() {
            if ($(this).val().trim() === '') {
                $(this).addClass('is-invalid');
                valid = false;
            } else {
                $(this).removeClass('is-invalid');
            }
        });
        if (!valid) {
            e.preventDefault();
            alert('Please fill all required fields.');
            return false;
        }
    });


    // ============================================
    // 5. IMAGE PREVIEW (Before Upload)
    // ============================================
    $(document).on('change', '.image-upload', function() {
        var reader = new FileReader();
        var preview = $(this).data('preview');
        reader.onload = function(e) {
            $(preview).attr('src', e.target.result).show();
        };
        if (this.files[0]) {
            reader.readAsDataURL(this.files[0]);
        }
    });


    // ============================================
    // 6. TOAST NOTIFICATION
    // ============================================
    window.showToast = function(message, type) {
        type = type || 'success';
        var bgColor = type === 'success' ? '#28a745' : 
                     type === 'error' ? '#dc3545' : 
                     type === 'warning' ? '#ffc107' : '#17a2b8';
        
        var toast = $('#toast-notification');
        if (toast.length === 0) {
            $('body').append(`
                <div id="toast-notification" style="
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    z-index: 9999;
                    padding: 15px 25px;
                    border-radius: 8px;
                    color: #fff;
                    font-weight: 500;
                    box-shadow: 0 4px 20px rgba(0,0,0,0.2);
                    display: none;
                    min-width: 250px;
                    max-width: 450px;
                ">
                    <i class="icofont-check-circled mr-2"></i>
                    <span class="toast-message"></span>
                </div>
            `);
            toast = $('#toast-notification');
        }
        
        toast.css('background', bgColor);
        toast.find('.toast-message').text(message);
        toast.fadeIn(300);
        
        setTimeout(function() {
            toast.fadeOut(500);
        }, 3000);
    };


    // ============================================
    // 7. BULK ACTION (Select All)
    // ============================================
    $(document).on('change', '.select-all', function() {
        $('.select-item').prop('checked', $(this).prop('checked'));
    });

    $(document).on('change', '.select-item', function() {
        var allChecked = $('.select-item:checked').length === $('.select-item').length;
        $('.select-all').prop('checked', allChecked);
    });


    // ============================================
    // 8. STATUS TOGGLE (Active/Inactive)
    // ============================================
    $(document).on('click', '.toggle-status', function(e) {
        e.preventDefault();
        var url = $(this).attr('href');
        var icon = $(this).find('i');
        
        $.ajax({
            url: url,
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    icon.toggleClass('icofont-check-circled icofont-close-circled');
                    icon.css('color', response.status === 'active' ? '#28a745' : '#dc3545');
                    showToast('Status updated successfully!', 'success');
                } else {
                    showToast('Failed to update status!', 'error');
                }
            },
            error: function() {
                showToast('An error occurred!', 'error');
            }
        });
    });


    // ============================================
    // 9. SEARCH FILTER (Live Search)
    // ============================================
    $(document).on('keyup', '.live-search', function() {
        var value = $(this).val().toLowerCase();
        var target = $(this).data('target');
        $(target + ' tbody tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });


    // ============================================
    // 10. EXPORT BUTTON (CSV Export)
    // ============================================
    $(document).on('click', '.export-csv', function() {
        var table = $(this).data('table');
        var filename = $(this).data('filename') || 'export.csv';
        var csv = [];
        var rows = $(table + ' tbody tr');
        
        // Get headers
        var headers = [];
        $(table + ' thead th').each(function() {
            var text = $(this).text().trim();
            if (text && !text.includes('Action') && !text.includes('Image')) {
                headers.push(text);
            }
        });
        csv.push(headers.join(','));
        
        // Get data
        rows.each(function() {
            var row = [];
            $(this).find('td').each(function() {
                var text = $(this).text().trim();
                if (text) {
                    row.push('"' + text + '"');
                }
            });
            if (row.length > 0) {
                csv.push(row.join(','));
            }
        });
        
        // Download
        var blob = new Blob(['\uFEFF' + csv.join('\n')], { type: 'text/csv;charset=utf-8;' });
        var link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = filename;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    });


    // ============================================
    // 11. TOOLTIP INIT
    // ============================================
    if ($.fn.tooltip) {
        $('[data-toggle="tooltip"]').tooltip();
    }


    // ============================================
    // 12. PASSWORD SHOW/HIDE
    // ============================================
    $(document).on('click', '.toggle-password', function() {
        var input = $(this).closest('.input-group').find('input');
        var icon = $(this).find('i');
        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            icon.removeClass('icofont-eye-blocked').addClass('icofont-eye');
        } else {
            input.attr('type', 'password');
            icon.removeClass('icofont-eye').addClass('icofont-eye-blocked');
        }
    });


    // ============================================
    // 13. RICH TEXT EDITOR (Summernote)
    // ============================================
    if ($.fn.summernote) {
        $('.summernote').summernote({
            height: 300,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['fontname', ['fontname']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });
    }


    // ============================================
    // 14. DATE PICKER
    // ============================================
    if ($.fn.datepicker) {
        $('.datepicker').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        });
    }


    // ============================================
    // 15. AUTO-HIDE ALERTS
    // ============================================
    $('.alert-auto-hide').delay(5000).fadeOut(500);


    // ============================================
    // 16. CONFIRM BEFORE SUBMIT
    // ============================================
    $(document).on('click', '.confirm-submit', function(e) {
        e.preventDefault();
        var form = $(this).closest('form');
        var message = $(this).data('message') || 'Are you sure you want to submit?';
        if (confirm(message)) {
            form.submit();
        }
    });


    // ============================================
    // 17. CUSTOM FILE INPUT LABEL
    // ============================================
    $(document).on('change', '.custom-file-input', function() {
        var filename = $(this).val().split('\\').pop();
        var label = $(this).siblings('.custom-file-label');
        if (filename) {
            label.text(filename);
        } else {
            label.text('Choose file...');
        }
    });


    // ============================================
    // 18. FILTER BY ROLE (Users page)
    // ============================================
    $('.filter-role').on('change', function() {
        var role = $(this).val();
        if (role) {
            $('#userTable tbody tr').each(function() {
                var roleText = $(this).find('td:eq(4) .badge').text().toLowerCase();
                if (roleText === role) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        } else {
            $('#userTable tbody tr').show();
        }
    });


    // ============================================
    // 19. PASSWORD MATCH VALIDATION
    // ============================================
    $('form').on('submit', function(e) {
        var password = $('#password').val();
        var confirm = $('#confirm_password').val();
        if (password && confirm && password !== confirm) {
            e.preventDefault();
            alert('Passwords do not match!');
            $('#confirm_password').focus();
            return false;
        }
    });

});
