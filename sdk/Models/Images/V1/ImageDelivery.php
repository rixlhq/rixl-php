<?php

namespace Rixl\Sdk\Models\Images\V1;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ImageDelivery implements Parsable 
{
    /**
     * @var array<ImageVariant>|null $variants Ascending by width. The last candidate is the full-size image.
    */
    private ?array $variants = null;
    
    /**
     * @var string|null $version Changes whenever the image or poster is replaced.
    */
    private ?string $version = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ImageDelivery
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ImageDelivery {
        return new ImageDelivery();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'variants' => fn(ParseNode $n) => $o->setVariants($n->getCollectionOfObjectValues([ImageVariant::class, 'createFromDiscriminatorValue'])),
            'version' => fn(ParseNode $n) => $o->setVersion($n->getStringValue()),
        ];
    }

    /**
     * Gets the variants property value. Ascending by width. The last candidate is the full-size image.
     * @return array<ImageVariant>|null
    */
    public function getVariants(): ?array {
        return $this->variants;
    }

    /**
     * Gets the version property value. Changes whenever the image or poster is replaced.
     * @return string|null
    */
    public function getVersion(): ?string {
        return $this->version;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('variants', $this->getVariants());
        $writer->writeStringValue('version', $this->getVersion());
    }

    /**
     * Sets the variants property value. Ascending by width. The last candidate is the full-size image.
     * @param array<ImageVariant>|null $value Value to set for the variants property.
    */
    public function setVariants(?array $value): void {
        $this->variants = $value;
    }

    /**
     * Sets the version property value. Changes whenever the image or poster is replaced.
     * @param string|null $value Value to set for the version property.
    */
    public function setVersion(?string $value): void {
        $this->version = $value;
    }

}
