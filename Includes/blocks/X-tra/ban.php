<?PHP

	$sql_rotate = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'rotate'");
	list($rotate) = mysql_fetch_array($sql_rotate);

	if ($rotate == 1 )
	{

		$sql_timer = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'timer'");
		list($timer) = mysql_fetch_array($sql_timer);

		?>

		<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
		<html xmlns="http://www.w3.org/1999/xhtml">
		<head>
			<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
			<meta http-equiv='Refresh' content='<?PHP echo"	" . $timer . ""; ?>' />
			<title>Document sans titre</title>
		</head>

		<?PHP

			$blok['content'] .= "<table border=\"0\" width=\"100%\">\n";
			$blok['content'] .= "<tr>\n";
			$blok['content'] .= "<td>\n";

			$sql8 = mysql_query("SELECT id, code, affichage FROM " . $nuked['prefix']  . "_xtra_partner WHERE categorie = '2' ORDER BY rand()");
			while(list($id, $code, $affichage) = mysql_fetch_array($sql8))
			{

				$blok['content'] .= "	<div align=\"center\">" . $code . "</div>";

				$affiche = $affichage + 1;

				$upd = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner SET affichage = " . $affiche . " WHERE id = " . $id . "");

			}

			$blok['content'] .= " </td>\n";
			$blok['content'] .= "</tr>\n";
			$blok['content'] .= "</table>\n";

		}
		else
		{

		?>

		<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
		<html xmlns="http://www.w3.org/1999/xhtml">
		<head>
			<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
			<title>Document sans titre</title>
		</head>

		<?PHP

			$blok['content'] .= "<table border=\"0\" width=\"100%\">\n";
			$blok['content'] .= "<tr>\n";
			$blok['content'] .= "<td>\n";

			$sql8 = mysql_query("SELECT id, code, affichage FROM " . $nuked['prefix']  . "_xtra_partner WHERE categorie = '2' ORDER BY rand()");
			while(list($id, $code, $affichage) = mysql_fetch_array($sql8))
			{

				$blok['content'] .= "	<div align=\"center\">" . $code . "</div>";

				$affiche = $affichage + 1;

				$upd = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner SET affichage = " . $affiche . " WHERE id = " . $id . "");

			}

			$blok['content'] .= " </td>\n";
			$blok['content'] .= "</tr>\n";
			$blok['content'] .= "</table>\n";
			
		}

		?>

<body>
</body>
</html>
