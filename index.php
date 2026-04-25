<?php
ob_start();
session_start();
error_reporting(E_WARNING);
?>
<?php
 ini_set('default_charset','UTF-8');
?>


<?php
    define('url', 'http://localhost/teste/ia-dess/');

    $paginas = array('404', 'corpo-discente', 'corpo-docente', 'equipe', 'lista_publicacoes', 'login', 'pesquisa', 'publicacoes', 'quem-somos', 'missao', 'ensino', 'lista_disciplinas', 'extensao' );


    $url = explode('/', $_GET['url']);
    $arquivo = $url[0];
    $identificador = $url[1];
?>
<?php include 'config.php';?>
<?php
                        if($arquivo != '' && in_array($arquivo, $paginas))
                        {
                            include "$arquivo.php";
                        }
                        elseif($arquivo == '')
                        {
                            include 'home.php';
                        }
                        else
                        {
                            include '404.php';
                        }
                    ?>

<?php ob_end_flush(); ?>
