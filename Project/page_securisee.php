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
		require_once("header/header.php");
		require_once("footer/footer.php");
		require_once("sidebar/sidebar.php");
		inserthead("Boutique - PixelPlay") ?>
</head>
<body>
	<?php insertheader() ?>
	<div class="container">
		<?php insertsidebar() ?>
		<main class="centre_shop">
		<h2>Mes informations personnelles</h2>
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
				<td>Adresse</td>
				<td><?php echo $_SESSION['adresse']; ?></td>
			</tr>
			<tr>
				<td>Entreprise</td>
				<td><?php echo $_SESSION['entreprise']; ?></td>
			</tr>
		</table>
		</main>
		<?php insertfooter() ?>
	</div>

</body>
</html>