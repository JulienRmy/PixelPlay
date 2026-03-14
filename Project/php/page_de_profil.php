<!DOCTYPE html>
<html>
<head>
	<style>
        table {
            border-collapse: collapse;
            width: 50%;
        }


       th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }


       th {
            background-color: #f2f2f2;
        }
    </style>
	<?php 
		require_once("head/head.php");
		require_once("../header/header.php");
		require_once("../footer/footer.php");
		inserthead("Profil - PixelPlay") ?>
</head>
<body>
	<?php insertheader() ?>
	<div class="container">
		<main class="centre">
		<h2>Mes informations personnelles</h2>
		<?php if ($_SESSION['type']=="Vendeur"||$_SESSION['type']=="Admin"){ ?>
		<table>
			<tr>
				<td>Nom</td>
				<td><?php echo $_SESSION['nom']; ?></td>
			</tr>
			<tr>
				<td>Prenom</td>
				<td><?php echo $_SESSION['prenom']; ?></td>
			</tr>
			<tr>
				<td>Email</td>
				<td><?php echo $_SESSION['email']; ?></td>
			</tr>
			<tr>
				<td>Type</td>
				<td><?php echo $_SESSION['type']; ?></td>
			</tr>
			<tr>
				<td>Rib</td>
				<td><?php echo $_SESSION['rib']; ?></td>
			</tr>
			<tr>
				<td>Entreprise</td>
				<td><?php echo $_SESSION['entreprise']; ?></td>
			</tr>
		</table>
		<?php }else if ($_SESSION['type']=="Client"){ ?>
			<table>
			<tr>
				<td>Nom</td>
				<td><?php echo $_SESSION['nom']; ?></td>
			</tr>
			<tr>
				<td>Prenom</td>
				<td><?php echo $_SESSION['prenom']; ?></td>
			</tr>
			<tr>
				<td>Email</td>
				<td><?php echo $_SESSION['email']; ?></td>
			</tr>
			<tr>
				<td>Type</td>
				<td><?php echo $_SESSION['type']; ?></td>
			</tr>
		</table>
		<?php } ?>
		</main>
		<?php insertfooter() ?>
	</div>

</body>
</html>