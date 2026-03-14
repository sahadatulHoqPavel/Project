<?php
// 1st project from anisul islam java tutorial lesson no :96,,(Problem solving)


class box {
    
    public $height;
    public $width;
    public $depth;

    public function __construct($h,$w,$d){
        $this-> height =$h;
        $this-> width= $w;
        $this-> depth = $d;

    }
    public function displayVol(){

         $vol = $this->height * $this->width * $this-> depth ;
        return "Equal :  ".$vol."\n";
    }

}
fscanf(STDIN,"%d %d %d",$a,$b,$c);
$boxVollume = new box($a,$b,$c);
echo $boxVollume-> displayVol();
echo"\n";
fscanf(STDIN,"%d %d %d",$x,$y,$z);
$boxVollume2 =new box($x,$y,$z);
echo $boxVollume2-> displayVol();

?>