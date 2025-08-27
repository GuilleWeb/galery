<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="description" content="Galery of favorites.">
    <meta name="author"content="GuilleWeb">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Galery</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
	<input type="checkbox"id="nav_act">
	<nav>
		<h1><a href="../">GuilleWeb</a></h1>
		<label for="nav_act">menu</label>
		<ul>
			<li><a href="../">home</a></li>
			<li><a href="../#services">about</a></li>
			<li><a href="../portafolio">portfolio</a></li>
			<li><a href="../#contact">contact</a></li>
		</ul>
	</nav>
</header>
<section class="back">
	<img src="portada.rar">	
</section>
<section class="dash">
	<p><small>Photo-a-day by</small></p>
	<h1>GuilleWeb</h1>
	<p><cite>"photos of my favorites"</cite></p>
	<br><br><br>
	<button onclick="location.href='/guilleweb/card/#'">SIGUIENTE</button>
</section>
<section id="albun"class="content">
	<article class="info">
<?php
error_reporting(0);
$t=array('all','animal','fiction'
			,'nature','reality');
if(isset($_GET['tag'])&&
	!empty($_GET['tag'])){
	$act=$_GET['tag'];
}else{
	$act="all";
}
for($e=0;$e<count($t);$e++){
	if($t[$e]===$act){
		$acti="act";
	}else{
		$acti="";
	}
		echo '<a class="'.$acti.'"href="?tag='.$t[$e].'#albun">'.$t[$e].'</a>';
}
?>
	</article>
	<article class="flexbox">
<?php
$pic=scandir("../galery");
rsort($pic);
for ($i=0;$i<count($pic);$i++){
	$ex=new SplFileInfo($pic[$i]);
	$ex=$ex->getExtension();
	if($ex==="png"||$ex==="jpg"){
		$info=explode("_", $pic[$i]);
		$name=explode(".",$info[1]);
		$info=explode(".",$info[2]);
		if($act==="all"){
			echo '<aside class="item">
				<h2>'.$name[0].'</h2>
			 	<img src ="'.$pic[$i].'">
			 </aside>';
		}else{
			if($info[0]===$act){
				echo '<aside class="item">
					<h2>'.$name[0].'</h2>
				 	<img src ="'.$pic[$i].'">
				 </aside>';
			}
		}
	}
}
?>
	</article>
	<article class="foot">
    <li><a href=" mailto:contacto@guilleweb.cf">contacto@guilleweb.cf</a></li>
    <li><a href="tel:+502%205253%201776"> +502 5253 1776</a></li>
    <lo> 01014 GUATEMALA CITY</lo>
	<br> 2019 <b><a href="../">GW;</a></b> All RightsReserved.</p>
	</article>
</section><!--
</body>
</html>