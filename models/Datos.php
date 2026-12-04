<?php
function all(string $sql,array $p=[]):array {global $pdo;$s=$pdo->prepare($sql);$s->execute($p);return $s->fetchAll();}
function one(string $sql,array $p=[]):?array {return all($sql,$p)[0]??null;}
function run(string $sql,array $p=[]):void {global $pdo;$s=$pdo->prepare($sql);$s->execute($p);}
function transaction(callable $f):void {global $pdo;$pdo->beginTransaction();try{$f();$pdo->commit();}catch(Throwable $e){$pdo->rollBack();throw $e;}}
function options(string $sql,array $p=[]):array {return array_column(all($sql,$p),'label','id');}
