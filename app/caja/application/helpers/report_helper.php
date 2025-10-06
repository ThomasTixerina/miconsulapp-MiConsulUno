<?php
if ( ! function_exists('get_simple_date_ranges'))
{
    function get_simple_date_ranges()
    {
        $today =  date('Y-m-d');
        $yesterday = date('Y-m-d', mktime(0,0,0,date("m"),date("d")-1,date("Y")));
        $six_days_ago = date('Y-m-d', mktime(0,0,0,date("m"),date("d")-6,date("Y")));
        $start_of_this_month = date('Y-m-d', mktime(0,0,0,date("m"),1,date("Y")));
        $end_of_this_month = date('Y-m-d',strtotime('-1 second',strtotime('+1 month',strtotime(date('m').'/01/'.date('Y').' 00:00:00'))));
        $start_of_last_month = date('Y-m-d', mktime(0,0,0,date("m")-1,1,date("Y")));
        $end_of_last_month = date('Y-m-d',strtotime('-1 second',strtotime('+1 month',strtotime((date('m') - 1).'/01/'.date('Y').' 00:00:00'))));
        $start_of_this_year =  date('Y-m-d', mktime(0,0,0,1,1,date("Y")));
        $end_of_this_year =  date('Y-m-d', mktime(0,0,0,12,31,date("Y")));
        $start_of_last_year =  date('Y-m-d', mktime(0,0,0,1,1,date("Y")-1));
        $end_of_last_year =  date('Y-m-d', mktime(0,0,0,12,31,date("Y")-1));
        $start_of_time =  date('Y-m-d', 0);

        return array(
            $today. '/' . $today 								=> "Hoy",
            $yesterday. '/' . $yesterday						=> "Ayer",
            $six_days_ago. '/' . $today 						=> "Últimos 7 dias",
            $start_of_this_month . '/' . $end_of_this_month		=> "Este Mes",
            $start_of_last_month . '/' . $end_of_last_month		=> "Mes Pasado",
            $start_of_this_year . '/' . $end_of_this_year	 	=> "Este Año",
            $start_of_last_year . '/' . $end_of_last_year		=> "Año Pasado",
            $start_of_time . '/' . 	$today						=> "Todos los tiempo",
        );
    }
}
if ( ! function_exists('get_months'))
{
    function get_months()
    {
        $months = array();
        for($k=1;$k<=12;$k++)
        {
            $cur_month = mktime(0, 0, 0, $k, 1, 2000);
            $months[date("m", $cur_month)] = date("M",$cur_month);
        }

        return $months;
    }
}
if ( ! function_exists('get_days'))
{
    function get_days()
    {
        $days = array();

        for($k=1;$k<=31;$k++)
        {
            $cur_day = mktime(0, 0, 0, 1, $k, 2000);
            $days[date('d',$cur_day)] = date('j',$cur_day);
        }

        return $days;
    }
}
if ( ! function_exists('get_years'))
{
    function get_years()
    {
        $years = array();
        for($k=0;$k<10;$k++)
        {
            $years[date("Y")-$k] = date("Y")-$k;
        }

        return $years;
    }
}
function get_random_colors($how_many)
{
	$colors = array();
	
	for($k=0;$k<$how_many;$k++)
	{
		$colors[] = '#'.random_color();
	}
	
	return $colors;
}

function random_color()
{
    mt_srand((double)microtime()*1000000);
    $c = '';
    while(strlen($c)<6){
        $c .= sprintf("%02X", mt_rand(0, 255));
    }
    return $c;
}