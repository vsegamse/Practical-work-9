<?php
declare(strict_types=1);

trait HtmlRenderTrait
{
    public function render(array $data): string
    {
        $result = '';
        foreach ($data as $item) {
            $result .= "<p>$item</p>";
        }
        return $result;
    }

    public function getFormat(): string
    {
        return 'HTML';
    }
}

trait PlainRenderTrait
{
    public function render(array $data): string
    {
        return implode("\n", $data);
    }

    public function getFormat(): string
    {
        return 'Plain text';
    }
}

trait IdentifiableTrait
{
    // Трейт требует, чтобы класс сам предоставил id
    abstract public function getId(): int;

    public function getLabel(): string
    {
        return 'Объект #' . $this->getId();
    }
}

class Document
{
    use HtmlRenderTrait, PlainRenderTrait, IdentifiableTrait {
        // Конфликт render(): основной - HTML, текстовый - под псевдонимом
        HtmlRenderTrait::render insteadof PlainRenderTrait;
        PlainRenderTrait::render as renderPlain;

        // Конфликт getFormat(): основной - HTML, текстовый - под псевдонимом
        HtmlRenderTrait::getFormat insteadof PlainRenderTrait;
        PlainRenderTrait::getFormat as getPlainFormat;

        // Делаем getLabel() приватным
        getLabel as private;
    }

    public function __construct(private int $id) {}

    // Реализация абстрактного метода из IdentifiableTrait
    public function getId(): int
    {
        return $this->id;
    }

    public function printLabel(): void
    {
        echo $this->getLabel() . "\n";
    }
}

$doc = new Document(42);
$data = ['Первая строка', 'Вторая строка'];

echo "render():\n" . $doc->render($data) . "\n\n";
echo "renderPlain():\n" . $doc->renderPlain($data) . "\n\n";
echo "getFormat(): " . $doc->getFormat() . "\n";
echo "getPlainFormat(): " . $doc->getPlainFormat() . "\n";
echo "getId(): " . $doc->getId() . "\n";
echo "printLabel(): ";
$doc->printLabel();

// Вопрос 1: почему без insteadof код не скомпилируется?
// Два трейта содержат методы render() и getFormat() с одинаковыми именами.
// PHP не знает, какой из них взять, и выдаёт Fatal error (конфликт методов).
// insteadof выбирает нужный метод, а as даёт второму другое имя.

// Вопрос 2: почему трейт может объявлять абстрактный метод, хотя он не класс?
// Код трейта копируется в класс, который его подключает. Абстрактный метод
// говорит: "класс, который меня использует, должен реализовать getId()".
// Так трейт может вызывать $this->getId(), не зная заранее, как хранится id.
// Если класс не реализует метод, PHP выдаст ошибку.
