<?php

function optionFruits($options){
   foreach($options as $option){
     printf('<option vlaue="%s">%s</option>',strtolower($option), ucwords($option));
   }
}