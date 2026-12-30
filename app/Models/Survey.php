<?php
namespace App\Models;
use App\Core\Database;
class Survey {
    public function questions(): array {
        return [
          'Sekolah membiasakan peserta didik berperilaku religius dan berakhlak baik.',
          'Sekolah menyediakan lingkungan yang mendukung budaya literasi.',
          'Guru melaksanakan pembelajaran aktif dan inovatif.',
          'Sekolah mendukung pengembangan minat, bakat, dan prestasi peserta didik.',
          'Sekolah menjaga kebersihan dan kelestarian lingkungan.',
          'Sekolah menjalin komunikasi dan kemitraan yang baik dengan orang tua.'
        ];
    }
    public function save(int $userId, array $answers, string $suggestion): void {
        $db=Database::connect();
        $s=$db->prepare('INSERT INTO survey_answers(user_id,answers_json,suggestion,created_at) VALUES(?,?,?,NOW())');
        $s->execute([$userId,json_encode($answers,JSON_UNESCAPED_UNICODE),$suggestion]);
    }
    public function count(): int { return (int)Database::connect()->query('SELECT COUNT(*) FROM survey_answers')->fetchColumn(); }
}
