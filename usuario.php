<?php
    class usuario{
        private $nome;
        private $usuario;
        private $senha;

        public function getNome(){
            return $this->nome;

        }
        public function setNome(){
            return $this->nome;

        }
        public function getUsuario(){
            return $this->usuario;
         }

        public function setUsuario(){
            return $this->usuario;
         }
         public function getSenha(){
            return $this->senha;
         }

        public function setSenha(){
            return $this->senha;
         }
    }