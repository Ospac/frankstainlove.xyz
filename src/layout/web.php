<?php 
	$title = $title ?? "frankstainlove.xyz"
?>
<!DOCTYPE html>
<html lang="ko">
	<head>
		<meta charset="UTF-8">
		<title><?php echo $title ?></title>
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<link rel="stylesheet" href="/assets/css/stylesheet.css">
		<link rel="stylesheet" href="/assets/css/archive.css">
		<link rel="icon" type="image/x-icon" href="/assets/image/favicon.ico">
	</head>
	<body>
		<header>
			<ul>
				<a href="/archive/homepage-workshop/index">작은 웹</a>,
				<a href="/archive/homepage-workshop/html">HTML</a>,
				<a href="/archive/homepage-workshop/css">CSS</a>,
				<a href="/archive/markdown">markdown</a>
			</ul>
		</header>
		<main class="archive-container">
			<div class="archive-inner">
				<?php echo $body ?>
			</div>
		</main>
    <footer>
      <div class="page-size-wrapper">
	      Page Size: <span id="page-size"></span>
      </div>
    </footer>
	</body>
</html>
