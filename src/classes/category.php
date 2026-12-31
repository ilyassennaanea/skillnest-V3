<?php
class category{
    private int $id;
    private string $nom;
    private string $description;

    public function __construct(int $id ,string $nom , string $description){
            $this->id= $id;
            $this->nom =$nom;
            $this->description = $description;
    }

    public function getid() :int{
        return $this->id;
    }

    public function setid(int $id) :void{
        $this->id=$id;
    }

    public function getname():string{
       return $this->nom;
    }

    public function getdesc():string{
       return $this->description;
    }
}