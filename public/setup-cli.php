<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require __DIR__.'/_data.php';
$path=configPath();
if(file_exists($path)){fwrite(STDERR,"Configuração existente. Não sobrescrita.\n");exit(1);}
$secret=rtrim((string)fgets(STDIN),"\r\n");$password=rtrim((string)fgets(STDIN),"\r\n");
if($secret===''||strlen($password)<12){fwrite(STDERR,"Informe senha do banco e senha administrativa com pelo menos 12 caracteres.\n");exit(1);}
umask(0077);
if(file_put_contents($path,json_encode(['db_password'=>$secret],JSON_THROW_ON_ERROR),LOCK_EX)===false)exit(1);
try{
$p=db();
$p->exec("CREATE TABLE IF NOT EXISTS portfolio (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,kind ENUM('video','link') NOT NULL,title VARCHAR(160) NOT NULL,url VARCHAR(500) NOT NULL,description VARCHAR(500) NOT NULL DEFAULT '',position INT NOT NULL DEFAULT 0,active TINYINT NOT NULL DEFAULT 1) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$p->exec("CREATE TABLE IF NOT EXISTS admin_users (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,email VARCHAR(190) NOT NULL UNIQUE,password_hash VARCHAR(255) NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$p->exec("CREATE TABLE IF NOT EXISTS admin_attempts (ip_hash CHAR(64) PRIMARY KEY,attempts INT NOT NULL,window_start BIGINT NOT NULL) ENGINE=InnoDB");
$p->beginTransaction();
if(!$p->query('SELECT COUNT(*) FROM portfolio')->fetchColumn()){ $s=$p->prepare('INSERT INTO portfolio(kind,title,url,description,position,active) VALUES(?,?,?,?,?,?)');foreach(initialItems() as $i)$s->execute(array_values($i)); }
if(!$p->query('SELECT COUNT(*) FROM admin_users')->fetchColumn())$p->prepare('INSERT INTO admin_users(email,password_hash) VALUES(?,?)')->execute(['escotilhaprodutora@gmail.com',password_hash($password,PASSWORD_DEFAULT)]);
$p->commit(); echo "Banco e painel inicializados.\n";
}catch(Throwable $e){if(isset($p)&&$p->inTransaction())$p->rollBack();unlink($path);fwrite(STDERR,"Falha na instalação. Confira acesso ao MySQL e permissões de criação de tabelas.\n");exit(1);}
