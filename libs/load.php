<?php


function load_template($name){
//print("including $name.php ");
include"templates/$name.php";
}


function  validating_Credentials ($username,$password)
{
  if ($username=="kishore@gmail.com"  and $password=="12345" )
  {
    return true ;
  }
    else 
    {
  return false;
    }
}