<?php
namespace App\Models;
use App\Core\Database;
class Student {
    public function paginate(string $q, int $page, int $perPage=8): array {
        $db=Database::connect(); $where=' WHERE nisn LIKE ? OR name LIKE ? OR class_name LIKE ?'; $term='%'.$q.'%';
        $c=$db->prepare('SELECT COUNT(*) FROM students'.$where); $c->execute([$term,$term,$term]); $total=(int)$c->fetchColumn();
        $offset=($page-1)*$perPage;
        $s=$db->prepare('SELECT * FROM students'.$where.' ORDER BY name LIMIT '.$perPage.' OFFSET '.$offset); $s->execute([$term,$term,$term]);
        return ['rows'=>$s->fetchAll(),'total'=>$total,'pages'=>(int)ceil($total/$perPage)];
    }
    public function find(int $id): ?array { $s=Database::connect()->prepare('SELECT * FROM students WHERE id=?'); $s->execute([$id]); return $s->fetch() ?: null; }
    public function create(array $d): void { $s=Database::connect()->prepare('INSERT INTO students(nisn,name,class_name,phone_parent) VALUES(?,?,?,?)'); $s->execute([$d['nisn'],$d['name'],$d['class_name'],$d['phone_parent']]); }
    public function update(int $id,array $d): void { $s=Database::connect()->prepare('UPDATE students SET nisn=?,name=?,class_name=?,phone_parent=? WHERE id=?'); $s->execute([$d['nisn'],$d['name'],$d['class_name'],$d['phone_parent'],$id]); }
    public function delete(int $id): void { $s=Database::connect()->prepare('DELETE FROM students WHERE id=?'); $s->execute([$id]); }
    public function count(): int { return (int)Database::connect()->query('SELECT COUNT(*) FROM students')->fetchColumn(); }
}
