$(document).ready(function() {
    
    // Function to fetch and display blogs
    function fetchBlogs() {
        var search = $('#searchInput').val();
        var category = $('#categoryFilter').val();
        var date = $('#dateFilter').val();
        
        $('#blogContainer').html('<div class="loader"><div class="spinner"></div><p>Loading blogs...</p></div>');
        
        $.ajax({
            url: 'api_blogs.php',
            type: 'GET',
            data: {
                search: search,
                category: category,
                date: date
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    displayBlogs(response.data);
                } else {
                    $('#blogContainer').html('<div class="error-msg">Failed to load blogs.</div>');
                }
            },
            error: function() {
                $('#blogContainer').html('<div class="error-msg">Error connecting to server.</div>');
            }
        });
    }
    
    // Function to render HTML for blogs
    function displayBlogs(blogs) {
        var html = '';
        
        if (blogs.length === 0) {
            html = '<div class="no-results">No blogs found matching your criteria.</div>';
        } else {
            $.each(blogs, function(index, blog) {
                // If it is an external placeholder image, don't prepend 'uploads/'
                var imgUrl = blog.image_url;
                if(!imgUrl.startsWith('http')) {
                    // Check if it's default
                    if (blog.image && blog.image.startsWith('default_')) {
                         imgUrl = 'https://via.placeholder.com/800x400?text=' + encodeURIComponent(blog.category_name);
                    }
                }

                html += '<article class="blog-card">';
                html += '  <img src="' + imgUrl + '" alt="' + blog.title + '" class="blog-image">';
                html += '  <div class="blog-content">';
                html += '    <span class="category-badge">' + blog.category_name + '</span>';
                html += '    <h2 class="blog-title"><a href="detail.php?id=' + blog.id + '">' + blog.title + '</a></h2>';
                html += '    <p class="blog-excerpt">' + blog.short_description + '</p>';
                html += '    <div class="blog-meta">';
                html += '      <span><i class="far fa-calendar-alt"></i> ' + blog.formatted_date + '</span>';
                html += '      <a href="detail.php?id=' + blog.id + '" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>';
                html += '    </div>';
                html += '  </div>';
                html += '</article>';
            });
        }
        
        $('#blogContainer').html(html);
    }
    
    // Initial fetch
    if ($('#blogContainer').length) {
        fetchBlogs();
    }
    
    // Event listeners
    $('#searchBtn').on('click', function() {
        fetchBlogs();
    });
    
    $('#searchInput').on('keypress', function(e) {
        if (e.which == 13) {
            fetchBlogs();
        }
    });
    
    $('#categoryFilter, #dateFilter').on('change', function() {
        fetchBlogs();
    });
});
