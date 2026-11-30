<?php

namespace Rixl\Sdk\Media\V1\Projects\Item\Videos\Item\Subtitles\Translate;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class TranslatePostRequestBody implements Parsable 
{
    /**
     * @var string|null $source_subtitle_id The source_subtitle_id property
    */
    private ?string $source_subtitle_id = null;
    
    /**
     * @var array<string>|null $target_languages The target_languages property
    */
    private ?array $target_languages = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TranslatePostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TranslatePostRequestBody {
        return new TranslatePostRequestBody();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'source_subtitle_id' => fn(ParseNode $n) => $o->setSourceSubtitleId($n->getStringValue()),
            'target_languages' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setTargetLanguages($val);
            },
        ];
    }

    /**
     * Gets the source_subtitle_id property value. The source_subtitle_id property
     * @return string|null
    */
    public function getSourceSubtitleId(): ?string {
        return $this->source_subtitle_id;
    }

    /**
     * Gets the target_languages property value. The target_languages property
     * @return array<string>|null
    */
    public function getTargetLanguages(): ?array {
        return $this->target_languages;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('source_subtitle_id', $this->getSourceSubtitleId());
        $writer->writeCollectionOfPrimitiveValues('target_languages', $this->getTargetLanguages());
    }

    /**
     * Sets the source_subtitle_id property value. The source_subtitle_id property
     * @param string|null $value Value to set for the source_subtitle_id property.
    */
    public function setSourceSubtitleId(?string $value): void {
        $this->source_subtitle_id = $value;
    }

    /**
     * Sets the target_languages property value. The target_languages property
     * @param array<string>|null $value Value to set for the target_languages property.
    */
    public function setTargetLanguages(?array $value): void {
        $this->target_languages = $value;
    }

}
