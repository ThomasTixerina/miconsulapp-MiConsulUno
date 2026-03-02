<?php
//OJB: Check if for excel export process
if($export_excel == 1){
    ob_start();
    $this->load->view("partial/header_excel");
}else if(isset($_GET["sendemail"]) && $_GET["sendemail"] == 1){
    ob_start();
    $this->load->view("partial/header_excel");
}else{
    $this->load->view("partial/header");
}
?>
    <div id="page_title" style="margin-bottom:8px;"><?php echo $title ?></div>
    <div id="page_subtitle" style="margin-bottom:8px;"><?php echo $subtitle ?></div>
<?php if(isset($_GET["sendemail"]) && $_GET["sendemail"] == 1){ ?><div id="page_subtitle" style="margin-bottom:8px;"><div id="sendreport" class="btn btn-primary">Enviar reporte por e-mail al administrador de sistema</div></div><?php } ?>
    <div id="table_holder">
        <table class="tablesorter report table table-hover" id="sortable_table">
            <thead>
            <tr>
                <th>+</th>
                <?php foreach ($headers['summary'] as $header) { ?>
                    <th><?php echo $header; ?></th>
                <?php } ?>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($summary_data as $key=>$row) { ?>
                <tr<?php if (!$row[0]){ ?> class="<?php echo $row[1]=="<p></p>"?"warning":"info"; ?>" style="font:<?php echo $row[1]=="<p></p>"?"italic normal 115% serif":"normal bold 130% serif"; ?>;"<?php }?>>
                    <td<?php if (!$row[0]){ ?> style="padding:20px;"<?php }?>><?php if ($row[0]){ ?><a href="#" class="expand">+</a><?php }?></td>
                    <?php foreach ($row as $cell) { ?>
                        <td><?php echo $cell; ?></td>
                    <?php } ?>
                </tr>
                <tr>
                    <td colspan="100">
                        <table class="innertable" style="margin:15px;">
                            <thead>
                            <tr>
                                <?php foreach ($headers['details'] as $header) { ?>
                                    <th><?php echo $header; ?></th>
                                <?php } ?>
                            </tr>
                            </thead>

                            <tbody>
                            <?php foreach ($details_data[$key] as $row2) { ?>

                                <tr>
                                    <?php foreach ($row2 as $cell) { ?>
                                        <td><?php echo $cell; ?></td>
                                    <?php } ?>
                                </tr>
                            <?php } ?>
                            </tbody>
                        </table>

                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
<?php
if($export_excel == 1){
    $this->load->view("partial/footer_excel");
    $content = ob_end_flush();

    $filename = trim($filename);
    $filename = str_replace(array(' ', '/', '\\'), '', $title);
    $filename .= "_Export.xls";
    header('Content-type: application/ms-excel');
    header('Content-Disposition: attachment; filename='.$filename);
    echo $content;
    die();

}else if(isset($_GET["sendemail"]) && $_GET["sendemail"] == 1){

    $this->load->view("partial/footer_excel");
    $content = ob_get_contents();

    $filename = trim($filename)."_".$subtitle;
    $filename = str_replace(array(' ', '/', '\\'), '', $title."_".$subtitle);
    $filename .= "_Export.xls";
    //header('Content-type: application/ms-excel');
    //header('Content-Disposition: attachment; filename='.$filename);
    $this->load->model('Employee');
    $adminemail=$this->Employee->get_logged_in_employee_info()->email;
    $to = 'miconsul@miconsul.com';
    //define the subject of the email
    $subject = 'MiConsul: '.$title.' para '.$subtitle.$adminemail;






    $content = chunk_split(base64_encode($content));
    $uid = md5(uniqid(time()));
    $name = basename($filename);
    $header = "From: MiConsul <miconsul@miconsul.com> \r\nReply-To: MiConsul <miconsul@miconsul.com> \r\n";
    $header .= "MIME-Version: 1.0\r\n";
    $header .= "Content-Type: multipart/mixed; boundary=\"".$uid."\"\r\n\r\n";
    $header .= "This is a multi-part message in MIME format.\r\n";
    $header .= "--".$uid."\r\n";
    $header .= "Content-type:text/plain; charset=iso-8859-1\r\n";
    $header .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
    $header .= "A continuacion se anexa el reporte para ".$subtitle."\r\n\r\n";
    $header .= "--".$uid."\r\n";
    $header .= "Content-Type: application/ms-excel; name=\"".$filename."\"\r\n"; // use different content types here
    $header .= "Content-Transfer-Encoding: base64\r\n";
    $header .= "Content-Disposition: attachment; filename=\"".$filename."\"\r\n\r\n";
    $header .= $content."\r\n\r\n";
    $header .= "--".$uid."--";
    if (mail($to, $subject, "", $header)) {
        echo "mail send ... OK"; // or use booleans here
    } else {
        echo "mail send ... ERROR!";
    }




    die();







































}else{
    $this->load->view("partial/footer");
    ?>
    <script type="text/javascript" language="javascript">
        $(document).ready(function()
        {
            $(".tablesorter a.expand").click(function(event)
            {
                $(event.target).parent().parent().next().find('.innertable').toggle();

                if ($(event.target).text() == '+')
                {
                    $(event.target).text('-');
                }
                else
                {
                    $(event.target).text('+');
                }
                return false;
            });
            $("#sendreport").click(function(event)
            {
                $.ajax({
                    url: "<?php echo $_SERVER["PHP_SELF"]; ?>?sendemail=1",
                    cache: false,
                    success: function(){
                        alert("Reporte enviado.");
                    }
                });
                return false;
            });

        });
    </script>
<?php
} // end if not is excel export 
?>