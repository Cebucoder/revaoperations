<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Page Not Found</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
		@import url('https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@0,100..700;1,100..700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');

		*{ padding: 0; margin: 0; box-sizing: border-box; scrollbar-width: thin;}

		:root{
			--body-color:#131212;
			--button-color:#74421e;
			--button-hover:#be7011;
			--heading-color:#fff;
			--sub-heading:#361402;
			--heading-font:"Josefin Sans", sans-serif;
			--heading-font-size:40px;
		}


		::selection{
			color: #fff;
			background: #be7011;
			padding: 10px 0;
		}

		ul, li, a{ text-decoration: none; list-style: none; color: inherit; }
		img{display: block;}

		body{ /* font-family: "Lato", sans-serif; */ font-family: "Poppins", sans-serif; font-size: 16px; color: var(--body-color); overflow-x: hidden; }
		.wrapme{ max-width: 1400px; width: 100%; margin: 0 auto; position: relative; /* background: pink; */  padding: 0 25px;}

		a{ text-decoration: none; -webkit-transition: all .3s linear; transition: all .3s linear;}
		.four_bck_home{font-weight:bold; color: var(--button-color);		}
		.four_o_four_con{ min-height:0; padding-bottom: 50px; }
		.four_o_four_con::before { content: ''; top: 0; left: 0; position: absolute; width: 100%; height: 100%; background: url(wp-content/themes/firstwptheme/images/404.png);  background-repeat: no-repeat; background-size: auto; object-fit: cover; background-size: cover; background-repeat: no-repeat; background-position: center; opacity: .1; }
		.four_o_four_main_con { width: 100%; min-height: 0; }
		.four_o_head_info { text-align: center; margin-top: 200px; }
		.four_o_head_info h1 { font-size: 50px; }
		.four_o_head_info p{ padding-top:30px; }

		


.search_con {
  width: 100%;
  text-align: center;
  display: flex;
  justify-content: center;
  max-width: 600px;
  margin: 80px auto 45px;
  height: 60px;
}

.search_con input {
  width: 100%;
  padding: 0 20px;
  font-size: inherit;
  font-family: inherit;
  outline: var(--button-color);
  border: 1.5px solid var(--body-color);
}

.search_con {
	margin: 50px auto 45px;
  gap: 5px;
}

.search_con button {
  width: 170px;
  background: var(--body-color);
  border: none;
  color: #ffff;
  font-size: inherit;
  font-size: ;
  font-family: inherit;
}

.search_con button:hover {
	opacity: .9;
	cursor: pointer;
}

.loader {
  width: 60px;
  aspect-ratio: 4;
  --_g: no-repeat radial-gradient(circle closest-side,#000 90%,#0000);
  background: 
    var(--_g) 0%   50%,
    var(--_g) 50%  50%,
    var(--_g) 100% 50%;
  background-size: calc(100%/3) 100%;
  animation: l7 1s infinite linear;
  margin: 100px auto 0;
}
@keyframes l7 {
    33%{background-size:calc(100%/3) 0%  ,calc(100%/3) 100%,calc(100%/3) 100%}
    50%{background-size:calc(100%/3) 100%,calc(100%/3) 0%  ,calc(100%/3) 100%}
    66%{background-size:calc(100%/3) 100%,calc(100%/3) 100%,calc(100%/3) 0%  }
}


#search-results ul li {
  display: flex;
  gap: 20px;
  border: 1px solid var(--body-color);
  padding: 10px;
  background: #fff;
  box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;
}

#search-results ul {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

#search-results ul li a {
  width: 250px;
  height: auto;
  padding: 5px;
}

#search-results ul li a img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center;
  border-radius: 5px;
  overflow: hidden;
}

#search-results {
  max-width: 1000px;
  margin: 90px auto 0;
}

.page_search_title a strong {
  font-size: 24px;
  font-weight: 500;
}

.page_search_title a {
  padding: 0 !important;
}




    </style>
</head>
<body>

<div class="four_o_four_con">
	<div class="wrapme">
		<div class="four_o_four_main_con">
			<div class="four_o_head_info">
				<h1>Oops! Page Not Found</h1>
				<p>The page you are looking for doesn’t exist. Try searching below:</p>
			</div>

				<!-- Search Form -->
				<form id="live-search-form">
					<div class="search_con">
						<input type="text" id="search-input" name="s" placeholder="Search here..." autocomplete="off" required>
						<button type="submit">Search</button>
					</div>
				</form>

			<!-- Search Results Container -->
			<div id="search-results"></div>
		</div>
	</div>
</div>

 
<script>
	jQuery(document).ready(function($) {
		$('#live-search-form').on('submit', function(e) {
			e.preventDefault(); // Prevent form redirection
			
			var searchQuery = $('#search-input').val();
			if (searchQuery.length > 0) {
				$.ajax({
					url: '<?php echo site_url(); ?>/wp-admin/admin-ajax.php',
					type: 'POST',
					data: {
						action: 'custom_live_search',
						s: searchQuery
					},
					beforeSend: function() {
						$('#search-results').html('<div class="loader"></div>');
					},
					success: function(response) {
						$('#search-results').html(response);
					}
				});
			} else {
				// $('#search-results').html('');
			}
		});
	});
</script>

</body>
</html>
