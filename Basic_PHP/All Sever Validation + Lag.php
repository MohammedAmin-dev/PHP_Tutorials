<?php

error_reporting(E_ALL);

ini_set('display_errors',1);

session_start();

include('dbconn.php');

//1st validation

if($_SERVER['REQUEST_METHOD']=='POST'){

    $name=trim($_POST['name']);

    $eml=trim($_POST['eml']);

    $sx=trim($_POST['sex']);

    $uname=trim($_POST['uname']);

    $pass=trim($_POST['pass']);

    //2nd validation empty check there are two ways

    //Option A (advanced)

 if(!empty($name) &&!empty($eml)){

        //option B

  if($uname!=''  &&  $pass!=''){

  //3rd  strlen and str_word_count

  //strlen()

   if(strlen($name)>=9  && strlen($uname)>=5){

                //str_word_count

     if(str_word_count($name)>= 3 && str_word_count($uname)==1){

                //4th preg_match and ctype

       if(!preg_match("/['=;]/",$uname)){

                    //ctype_alnum for username  no space and number

         if(ctype_alnum($uname)){

                        //i choose ctype_alnum becuse iwant to enter users num and letters with out spaces

                        //ctype_aplha  letters only no space,digits

                        //ctype_digit numbers only no letters

                        //ctype_alnum letters and numbers (username) no space

                        //5th Email Check

           if(filter_var($eml,FILTER_VALIDATE_EMAIL)){

                            //6th Password Strong after hashed

            if(preg_match("/^(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9]).+$/",$pass)){

                                //8th  str_contains

             if(!str_contains($uname,'Admin')){

                                    //9th in_array 

                                    $sex_allowed=["M","F"];

               if(in_array($sx,$sex_allowed)){

                 //10 next username and Email Duplicate Check

                  //E-mail Check

                   $eml_check=$conn->query("select * from users where Email='$eml'");

                if($eml_check->num_rows==0){

                                            

                   // Username Duplicate

                  $uname_check=$conn->query("select * from users where Username='$uname'");

                    if($uname_check->num_rows==0){

                       //7th pass hash

                       $pass_hashed=password_hash($pass,PASSWORD_DEFAULT);

                       $sql="insert into users 

                       (Name,Email,Sex,Username,Password) values 

                       ('$name','$eml','$sx','$uname','$pass_hashed')";

                      if($conn->query($sql)==true){

                         echo "<script>alert('Account Created Sucssesfully ✅Plese Login');</script>";

                                                          

                           }

                             else{

                                  die('Failled!');

                              }





                                                    

                                                    

                                 }

                                    else{

                                       echo "This Username is Taken!"."<br>";

                                         echo "Plese Choose Another!";

                                               }

                                            

                                            

                                        }

                                        else{

                                            echo "This E-mail Is Already Registerd!";

                                        }

                                        

                                    }

                                    else{

                                        echo "Invalid Character For Sex";

                                    }

                                    

                                    

                                }

                                else{

                                    echo "Username Admin is Not Allowed"."<br>";

                                    echo "Plese Choose Another valid Username!";

                                }

                                

                                

                            }

                            else{

                                echo "Password Must Have 1 Uppercase 1 Lowercase and Number";

                            }

                            

                        }

                        else{

                            echo "Invalid E-mail";

                        }

                        

                    }

                    else{

                                 echo "Invalid Characters In Username!!";

                    }

                    

                }

                else{

                            echo "Invalid Characters In Username!!";

                }

                }

                else{

                           echo "Invalid Character!!";

                    

                }

            }

            else{

                      echo "Invalid Character!!";

                

            }

            

        }

        else{

                    echo "All Fields are Require!";

            

        }

        

    }

    else{

        echo "All Fields are Require!";

    }

    

}



?>



<!DOCTYPE html>

<html lang="en">

<head>

  <meta charset="UTF-8">

  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <meta http-equiv="X-UA-Compatible" content="ie=edge">

  <title>Sign Up</title>

</head>

<style>

body{

  height: 100vh;

  margin: 0;

  align-items : center;

  justify-content : center;

  display: flex;

  flex-direction: columon;

  font-family: Georgia;

}

h1{

  text-align: center;

  font-family: Georgia;

}

fieldset{

  text-align: center;

  border: white;

  font-size : 20px;

  font-family: Georgia;

  

  

}

input{

  padding: 10px;

  text-align: center;

  font-size : 18px;

  border-radius: 10px ;

  font-family: Georgia;

  

}

button{

  padding: 17px;

  

  border: 2px solid;

  width: 100%;

  background: darkblue;

  color: white;

  font-weight: 25px;

  font-family: Georgia;

  border-radius : 10px;

    font-size: 15px;

    display: flex;

    justify-content : center;

    align-items : center;

    gap: 8px;

    margin: 0 auto;

    

  

  

}

 .btncircle{

   display: none;

   width: 14px;

   height: 14px;

   border: 2px solid rgba(255,255,255,0.4);

   border-radius : 50%;

   border-top: 2px solid white;

   animation: spin 0.8s linear infinite;

 }

 @keyframes spin{

   100%{transform:rotate(360deg);}

 }

  

</style>

<body>



  <form action="index.php" method="POST" autocomplete="on" id="frm">

    



  <fieldset>

      <h1> <b>Sign Up </b> </h1>

    Full Name :- <br>

    <input type="text" name="name" autofocus minlength="8" placeholder="Full Name" required><br><br>

    E-mail Adress :-  <br>

    <input type="email" name="eml" minlength="6" autofocus placeholder="E-mail" required><br><br>

    Choose Your Sex :- <br>

    

    <input type="radio" name="sex" value="M" required>Male

    <input type="radio" name="sex" id="" value="F" required />Female <br><br>

    Choose Username :- <br>

    <input type="text" name="uname" autofocus minlength="5" placeholder="Choose Username" required><br><br>

    Choose Password :- <br>

    <input type="hidden" name="reg_submit" value="1">

    <input type="password" name="pass" autocomplete="off" autofocus minlength="6" placeholder="Choose Password" required><br><br><br>

    <button type="submit" name="reg_submit" id="btn"><span id="text">Regitster</span><span id="circle" class="btncircle"></span></button>

  </fieldset>

      

  </form>

  

</body>

<script>

  

  const lag=3000;

  

  const form=document.getElementById("frm");

  const button=document.getElementById("btn");

  const circle=document.getElementById("circle");

  const text=document.getElementById("text");

    

  

  form.addEventListener("submit",function(event){

    event.preventDefault();

    button.disabled=true;

    circle.style.display="inline-block";

    text.textContent="Creating an Account...";

    setTimeout(function(){

      form.submit();

    },lag);

  });

 

  </script>

</html>