
<?php

class Student
{
    public string $studentId;

    public string $fullName;

    public string $gender;

    public int $birthYear;

    public float $scoreHtml;

    public float $scoreCss;

    public float $scorePhp;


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




    public function getTotalScore(): float
    {
        return
            $this->scoreHtml
            +
            $this->scoreCss
            +
            $this->scorePhp;
    }



    public function getAge(): int
    {
        return date("Y") - $this->birthYear;
    }



    public function getAverage(): float
    {
        return $this->getTotalScore() / 3;
    }


    // ==========================================
    // XẾP LOẠI
    // ==========================================

    public function getRank(): string
    {
        $average = $this->getAverage();

        if ($average >= 9.0) {

            return "Xuất sắc";

        } elseif ($average >= 8.0) {

            return "Giỏi";

        } elseif ($average >= 6.5) {

            return "Khá";

        } elseif ($average >= 5.0) {

            return "Trung bình";

        } else {

            return "Yếu";
        }
    }


    // ==========================================
    // HỌC BỔNG
    // ==========================================

    public function getScholarship(): string
    {
        $average = $this->getAverage();

        if ($average >= 8.0) {

            return "Có";

        }

        return "Không";
    }


    public function showInfo(): void
    {
        echo "
            <tr>

                <td>
                    {$this->studentId}
                </td>

                <td>
                    {$this->fullName}
                </td>

                <td>
                    {$this->gender}
                </td>

                <td>
                    {$this->birthYear}
                </td>

                <td>
                    {$this->scoreHtml}
                </td>

                <td>
                    {$this->scoreCss}
                </td>

                <td>
                    {$this->scorePhp}
                </td>

                <td>
                    " . number_format(
                        $this->getTotalScore(),
                        1
                    ) . "
                </td>

                <td>
                    " . number_format(
                        $this->getAverage(),
                        2
                    ) . "
                </td>

                <td>
                    {$this->getAge()}
                </td>

                <td>
                    {$this->getRank()}
                </td>

                <td>
                    {$this->getScholarship()}
                </td>

            </tr>
        ";
    }
}

?>
