<?php

declare(strict_types=1);

trait HtmlRenderTrait
{
    /**
     * @param string[] $data
     */
    public function render(array $data): string
    {
        $lines = array_map(
            static fn(string $item): string => "<p>" . htmlspecialchars($item, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "</p>",
            $data
        );

        return implode("\n", $lines);
    }

    public function getFormat(): string
    {
        return "HTML";
    }
}

trait PlainRenderTrait
{
    /**
     * @param string[] $data
     */
    public function render(array $data): string
    {
        return implode("\n", $data);
    }

    public function getFormat(): string
    {
        return "Plain text";
    }
}

trait IdentifiableTrait
{
    abstract public function getId(): int;

    public function getLabel(): string
    {
        return "Объект #" . $this->getId();
    }
}

class Document
{
    use HtmlRenderTrait, PlainRenderTrait, IdentifiableTrait {
        // 1. Разрешаем конфликт render(): основной оставляем HTML, текстовый выносим под псевдоним renderPlain
        HtmlRenderTrait::render insteadof PlainRenderTrait;
        PlainRenderTrait::render as renderPlain;

        // 2. Разрешаем конфликт getFormat(): основной оставляем HTML, текстовый выносим под псевдоним getPlainFormat
        HtmlRenderTrait::getFormat insteadof PlainRenderTrait;
        PlainRenderTrait::getFormat as getPlainFormat;

        // 4. Делаем getLabel() приватным в классе Document
        IdentifiableTrait::getLabel as private;
    }

    /*
     * Почему без insteadof код не скомпилируется:
     * HtmlRenderTrait и PlainRenderTrait содержат методы с одинаковыми именами (render и getFormat).
     * Если явно не указать через insteadof, какой именно метод должен победить, PHP не сможет
     * выбрать реализацию и выдаст фатальную ошибку компиляции/выполнения (Trait method collision).
     *
     * Почему трейт может объявлять абстрактный метод, хотя сам не является классом:
     * Трейт — это набор методов и свойств, который подмешивается в класс. Объявляя abstract метод,
     * трейт задаёт внутреннее «ожидание» (например, что класс вернёт свой ID), а конкретную
     * реализацию берёт из самого класса, который подключил трейт. Это позволяет трейту работать
     * с данными класса без жёсткой привязки к конкретному базовому классу.
     */

    public function __construct(
        private int $id
    ) {}

    public function getId(): int
    {
        return $this->id;
    }

    public function printLabel(): string
    {
        return $this->getLabel();
    }
}

$doc = new Document(42);
$sampleData = ["Первый абзац", "Второй абзац", "Третий абзац"];

echo "Метка через printLabel(): " . $doc->printLabel() . PHP_EOL;
echo "Формат по умолчанию: " . $doc->getFormat() . PHP_EOL;
echo "HTML-рендер:" . PHP_EOL . $doc->render($sampleData) . PHP_EOL . PHP_EOL;

echo "Текстовый формат: " . $doc->getPlainFormat() . PHP_EOL;
echo "Plain-рендер:" . PHP_EOL . $doc->renderPlain($sampleData) . PHP_EOL;