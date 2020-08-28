<?php
header( 'Content-type: text/html; charset=utf-8' );
echo 'Begin ...<br />';
for( $i = 0 ; $i < 100 ; $i++ )
{
    echo $i . '<br />';
    flush();
    ob_flush();
    sleep(10);
}
echo 'End ...<br />';
?>