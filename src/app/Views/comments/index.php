<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comments</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background: #f5f5f5; color: #333; line-height: 1.6;
        }
        .container { max-width: 720px; margin: 0 auto; padding: 20px 16px; }
        h1 { text-align: center; margin-bottom: 24px; font-size: 1.6rem; }

        /* Controls */
        .controls {
            display: flex; flex-wrap: wrap; gap: 8px;
            align-items: center; margin-bottom: 20px;
        }
        .controls label { font-size: 0.9rem; }
        .controls select, .controls button {
            padding: 6px 12px; border: 1px solid #ccc;
            border-radius: 4px; font-size: 0.9rem;
        }
        .btn-primary {
            background: #007bff; color: #fff; border: none;
            cursor: pointer; padding: 6px 16px; border-radius: 4px;
        }
        .btn-primary:hover { background: #0056b3; }

        /* Comments */
        .comments-list { margin-bottom: 24px; }
        .comment-item {
            background: #fff; border-radius: 6px; padding: 14px 16px;
            margin-bottom: 10px; box-shadow: 0 1px 3px rgba(0,0,0,.1);
        }
        .comment-body { margin-bottom: 10px; word-break: break-word; line-height: 1.5; }
        .comment-footer {
            display: flex; flex-wrap: wrap; gap: 10px;
            align-items: center; padding-top: 8px;
        }
        .comment-author {
            font-weight: 600; color: #333;
            border-bottom: 1px dashed #aaa; cursor: help;
        }
        .comment-date { color: #999; margin-left: auto; }
        .btn-delete {
            background: #dc3545; color: #fff; border: none;
            padding: 4px 12px; border-radius: 4px; cursor: pointer;
            font-size: 0.8rem;
        }
        .btn-delete:hover { background: #c82333; }
        .no-comments { text-align: center; color: #999; padding: 40px 0; }

        /* Pagination */
        .pagination {
            display: flex; gap: 6px; justify-content: center;
            margin: 16px 0 8px;
        }
        .page-btn {
            background: #fff; border: 1px solid #ccc;
            padding: 6px 14px; border-radius: 4px; cursor: pointer;
        }
        .page-btn.active { background: #007bff; color: #fff; border-color: #007bff; }
        .page-btn:hover:not(.active) { background: #e9ecef; }
        .info-bar { text-align: center; color: #888; font-size: 0.85rem; margin-bottom: 20px; }

        /* Form */
        .comment-form { background: #fff; border-radius: 6px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,.1); }
        .comment-form h2 { margin-bottom: 14px; font-size: 1.2rem; }
        .form-group { margin-bottom: 12px; }
        .form-group label { display: block; margin-bottom: 4px; font-size: 0.9rem; font-weight: 500; }
        .form-group input, .form-group textarea {
            width: 100%; padding: 8px 12px; border: 1px solid #ccc;
            border-radius: 4px; font-size: 0.95rem; font-family: inherit;
        }
        .form-group textarea { min-height: 80px; resize: vertical; }
        .form-group .error { color: #dc3545; font-size: 0.8rem; margin-top: 3px; display: none; }
        .form-group.has-error input,
        .form-group.has-error textarea { border-color: #dc3545; }
        .form-group.has-error .error { display: block; }

        /* Loading */
        .loading { text-align: center; padding: 20px; color: #999; }

        /* Toast */
        .toast {
            position: fixed; top: 20px; right: 20px;
            padding: 12px 20px; border-radius: 6px; color: #fff;
            font-size: 0.9rem; z-index: 999; display: none;
            box-shadow: 0 2px 8px rgba(0,0,0,.2);
        }
        .toast.success { background: #28a745; }
        .toast.error { background: #dc3545; }

        @media (max-width: 480px) {
            .container { padding: 12px 10px; }
            .comment-footer { flex-direction: column; align-items: flex-start; }
            .comment-date { margin-left: 0; }
            .controls { flex-direction: column; align-items: stretch; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Comments</h1>

        <div class="controls">
            <label for="sort_by">Sort:</label>
            <select id="sort_by">
                <option value="id">ID</option>
                <option value="date" selected>Date</option>
            </select>
            <select id="sort_dir">
                <option value="desc">Desc</option>
                <option value="asc">Asc</option>
            </select>
            <button class="btn-primary" id="refreshBtn">Refresh</button>
        </div>

        <div class="comments-list" id="commentsList">
            <div class="loading">Loading...</div>
        </div>

        <div class="comment-form">
            <h2>Add a comment</h2>
            <form id="commentForm">
                <div class="form-group" id="fg-name">
                    <label for="name">Email</label>
                    <input type="text" name="name" id="name" required>
                    <div class="error"></div>
                </div>
                <div class="form-group" id="fg-text">
                    <label for="text">Comment</label>
                    <textarea name="text" id="text" required></textarea>
                    <div class="error"></div>
                </div>
                <input type="hidden" name="csrf_test_name" id="csrf_field" value="<?= $csrfToken ?>">
                <button type="submit" class="btn-primary">Submit</button>
            </form>
        </div>
    </div>

    <div class="toast" id="toast"></div>

    <script>
    let CSRF_TOKEN = '<?= $csrfToken ?>';

    function refreshCSRF() {
        let m = document.cookie.match(/(?:^|;\s*)csrf_cookie_name=([^;]*)/);
        if (m) {
            CSRF_TOKEN = decodeURIComponent(m[1]);
            $('#csrf_field').val(CSRF_TOKEN);
        }
    }

    function loadComments(page, sortBy, sortDir) {
        $('#commentsList').html('<div class="loading">Loading...</div>');
        $.get('/comments', {
            page: page || 1,
            sort_by: sortBy || 'date',
            sort_dir: sortDir || 'desc'
        }, function(html) {
            $('#commentsList').html(html);
        }).fail(function() {
            $('#commentsList').html('<p class="no-comments">Failed to load comments.</p>');
        });
    }

    function showToast(message, type) {
        let $t = $('#toast');
        $t.text(message).removeClass('success error').addClass(type).fadeIn(200);
        setTimeout(function() { $t.fadeOut(300); }, 3000);
    }

    function validateEmail(email) {
        return /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(email);
    }

    function clearErrors() {
        $('.form-group').removeClass('has-error').find('.error').text('');
    }

    $(function() {
        let emailTimer;
        $('#name').on('input', function() {
            clearTimeout(emailTimer);
            let val = $(this).val().trim();
            if (val.length === 0) {
                $('#fg-name').removeClass('has-error');
                $('#fg-name .error').text('');
                return;
            }
            emailTimer = setTimeout(function() {
                if (!validateEmail(val)) {
                    $('#fg-name').addClass('has-error');
                    $('#fg-name .error').text('Please enter a valid email address.');
                } else {
                    $('#fg-name').removeClass('has-error');
                    $('#fg-name .error').text('');
                }
            }, 400);
        });
        let currentPage = 1;
        let currentSortBy = $('#sort_by').val();
        let currentSortDir = $('#sort_dir').val();

        loadComments(currentPage, currentSortBy, currentSortDir);

        $(document).on('click', '.page-btn', function() {
            currentPage = parseInt($(this).data('page'));
            loadComments(currentPage, currentSortBy, currentSortDir);
        });

        $('#refreshBtn').on('click', function() {
            currentSortBy = $('#sort_by').val();
            currentSortDir = $('#sort_dir').val();
            currentPage = 1;
            loadComments(currentPage, currentSortBy, currentSortDir);
        });

        $('#commentForm').on('submit', function(e) {
            e.preventDefault();
            clearErrors();

            let name = $('#name').val().trim();
            if (!validateEmail(name)) {
                $('#fg-name').addClass('has-error');
                $('#fg-name .error').text('Please enter a valid email address.');
                return;
            }

            $.ajax({
                url: '/comments',
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
                data: {
                    name: name,
                    text: $('#text').val()
                },
                dataType: 'json',
                success: function(res) {
                    refreshCSRF();
                    if (res.success) {
                        showToast('Comment added!', 'success');
                        $('#commentForm')[0].reset();
                        currentPage = 1;
                        loadComments(currentPage, currentSortBy, currentSortDir);
                    } else {
                        let errors = res.errors || {};
                        if (errors.name) {
                            $('#fg-name').addClass('has-error');
                            $('#fg-name .error').text(errors.name);
                        }
                        if (errors.text) {
                            $('#fg-text').addClass('has-error');
                            $('#fg-text .error').text(errors.text);
                        }
                    }
                },
                error: function(xhr) {
                    refreshCSRF();
                    let msg = 'Failed to add comment.';
                    try {
                        let resp = JSON.parse(xhr.responseText);
                        if (resp.errors) {
                            let errs = resp.errors;
                            if (errs.name) {
                                $('#fg-name').addClass('has-error');
                                $('#fg-name .error').text(errs.name);
                            }
                            if (errs.text) {
                                $('#fg-text').addClass('has-error');
                                $('#fg-text .error').text(errs.text);
                            }
                            return;
                        }
                        if (resp.message) msg = resp.message;
                    } catch(e) {}
                    showToast(msg, 'error');
                }
            });
        });

        $(document).on('click', '.btn-delete', function() {
            if (!confirm('Delete this comment?')) return;

            let id = $(this).data('id');

            $.ajax({
                url: '/comments/' + id,
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
                dataType: 'json',
                success: function(res) {
                    refreshCSRF();
                    if (res.success) {
                        showToast('Comment deleted!', 'success');
                        loadComments(currentPage, currentSortBy, currentSortDir);
                    } else {
                        showToast(res.message || 'Failed to delete.', 'error');
                    }
                },
                error: function() {
                    refreshCSRF();
                    showToast('Failed to delete comment.', 'error');
                }
            });
        });
    });
    </script>
</body>
</html>
