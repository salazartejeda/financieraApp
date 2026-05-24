<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

if ( ! function_exists('mlx_get_lang'))
{
    function mlx_get_lang($keyword = "")
    { 	
		$CI =& get_instance();
		
		/*
		if($keyword != '')
		{
			$query = $CI->Common_model->commonQuery('select * from languages where keyword = "'.$keyword.'"');			
			if($query->num_rows() == 0)
			{
				$datai = array( 'keyword' => $keyword,'lang_for' => 'back');
				$CI->Common_model->commonInsert('languages',$datai);
			}
		}
		*/
		
		//stripslashes
		$output = $CI->lang->line($keyword); 
		if(empty($output))
			return $keyword;
		else	
			return $output;
    }   
}