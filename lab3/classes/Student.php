<?php

class Student
{
    // Properties - thuộc tính
    public string $studentId;
    public string $fullName;
    public string $gender;
    public int $birthYear;
    public float $scoreHtml;
    public float $scoreCss;
    public float $scorePhp;

    // Constructor - phương thức khởi tạo
    public function __construct(
        string $studentId,
        string $fullName,
        string $gender,
        int $birthYear,
        float $scoreHtml,
        float $scoreCss,
        float $scorePhp
    ) {
        $this->studentId = $studentId;
        $this->fullName = $fullName;
        $this->gender = $gender;
        $this->birthYear = $birthYear;
        $this->scoreHtml = $scoreHtml;
        $this->scoreCss = $scoreCss;
        $this->scorePhp = $scorePhp;
    }

    // ================= Methods =================
    /**
     * Tính tổng điểm
     * @return float
     */
    public function getTotalScore(): float
    {
        return $this->scoreHtml + $this->scoreCss + $this->scorePhp;
    }

    /**
     *  Tính tuổi dựa trên năm sinh
     */
    public function getAge(): int
    {
        $currentYear = (int)date('Y');
        return $currentYear - $this->birthYear;
    }

    /**
     *  Tính điểm trung bình 3 môn
     */
    public function getAverage(): float
    {
        return round($this->getTotalScore() / 3, 2);
    }

    /**
     *  Xếp loại dựa trên điểm trung bình
     */
    public function getRank(): string
    {
        $avg = $this->getAverage();

        if ($avg >= 9.0) {
            return "Xuất sắc";
        } elseif ($avg >= 8.0) {
            return "Giỏi";
        } elseif ($avg >= 6.5) {
            return "Khá";
        } elseif ($avg >= 5.0) {
            return "Trung bình";
        } else {
            return "Yếu";
        }
    }
    

    /**
     *  Kiểm tra điều kiện đạt học bổng (Điểm TB >= 8.0 và không môn nào dưới 5.0)
     */
    public function getScholarship(): string
    {
        $avg = $this->getAverage();
        $hasNoFailedSubject = ($this->scoreHtml >= 5.0 && $this->scoreCss >= 5.0 && $this->scorePhp >= 5.0);

        if ($avg >= 8.0 && $hasNoFailedSubject) {
            return "<span class='badge bg-success'>Có</span>";
        }
        return "<span class='badge bg-secondary'>Không</span>";
    }

    // Hiển thị 1 dòng trong bảng
    public function showInfo(): void
    {
        echo "
            <tr>
                <td>{$this->studentId}</td>
                <td>{$this->fullName}</td>
                <td>{$this->gender}</td>
                <td>{$this->birthYear}</td>
                <td>{$this->scoreHtml}</td>
                <td>{$this->scoreCss}</td>
                <td>{$this->scorePhp}</td>
                <td>{$this->getTotalScore()}</td>
            </tr>
        ";
    }
}