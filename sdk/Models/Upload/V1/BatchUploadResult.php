<?php

namespace Rixl\Sdk\Models\Upload\V1;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Rixl\Sdk\Models\Google\Rpc\Status;
use Rixl\Sdk\Models\Images\V1\ImageUpload;
use Rixl\Sdk\Models\Videos\V1\VideoUpload;

/**
 * At most one of `video`, `image`, `error` may be set.
*/
class BatchUploadResult implements Parsable 
{
    /**
     * @var string|null $client_ref The client_ref property
    */
    private ?string $client_ref = null;
    
    /**
     * @var Status|null $error The Status type defines a logical error model suitable for gRPC and REST APIs.
    */
    private ?Status $error = null;
    
    /**
     * @var ImageUpload|null $image The image property
    */
    private ?ImageUpload $image = null;
    
    /**
     * @var int|null $index The index property
    */
    private ?int $index = null;
    
    /**
     * @var VideoUpload|null $video VideoUpload carries the upload URLs for a video and its poster. On renewal a URL is empty when that object has already been received.
    */
    private ?VideoUpload $video = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return BatchUploadResult
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): BatchUploadResult {
        return new BatchUploadResult();
    }

    /**
     * Gets the client_ref property value. The client_ref property
     * @return string|null
    */
    public function getClientRef(): ?string {
        return $this->client_ref;
    }

    /**
     * Gets the error property value. The Status type defines a logical error model suitable for gRPC and REST APIs.
     * @return Status|null
    */
    public function getError(): ?Status {
        return $this->error;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'client_ref' => fn(ParseNode $n) => $o->setClientRef($n->getStringValue()),
            'error' => fn(ParseNode $n) => $o->setError($n->getObjectValue([Status::class, 'createFromDiscriminatorValue'])),
            'image' => fn(ParseNode $n) => $o->setImage($n->getObjectValue([ImageUpload::class, 'createFromDiscriminatorValue'])),
            'index' => fn(ParseNode $n) => $o->setIndex($n->getIntegerValue()),
            'video' => fn(ParseNode $n) => $o->setVideo($n->getObjectValue([VideoUpload::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the image property value. The image property
     * @return ImageUpload|null
    */
    public function getImage(): ?ImageUpload {
        return $this->image;
    }

    /**
     * Gets the index property value. The index property
     * @return int|null
    */
    public function getIndex(): ?int {
        return $this->index;
    }

    /**
     * Gets the video property value. VideoUpload carries the upload URLs for a video and its poster. On renewal a URL is empty when that object has already been received.
     * @return VideoUpload|null
    */
    public function getVideo(): ?VideoUpload {
        return $this->video;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('client_ref', $this->getClientRef());
        $writer->writeObjectValue('error', $this->getError());
        $writer->writeObjectValue('image', $this->getImage());
        $writer->writeIntegerValue('index', $this->getIndex());
        $writer->writeObjectValue('video', $this->getVideo());
    }

    /**
     * Sets the client_ref property value. The client_ref property
     * @param string|null $value Value to set for the client_ref property.
    */
    public function setClientRef(?string $value): void {
        $this->client_ref = $value;
    }

    /**
     * Sets the error property value. The Status type defines a logical error model suitable for gRPC and REST APIs.
     * @param Status|null $value Value to set for the error property.
    */
    public function setError(?Status $value): void {
        $this->error = $value;
    }

    /**
     * Sets the image property value. The image property
     * @param ImageUpload|null $value Value to set for the image property.
    */
    public function setImage(?ImageUpload $value): void {
        $this->image = $value;
    }

    /**
     * Sets the index property value. The index property
     * @param int|null $value Value to set for the index property.
    */
    public function setIndex(?int $value): void {
        $this->index = $value;
    }

    /**
     * Sets the video property value. VideoUpload carries the upload URLs for a video and its poster. On renewal a URL is empty when that object has already been received.
     * @param VideoUpload|null $value Value to set for the video property.
    */
    public function setVideo(?VideoUpload $value): void {
        $this->video = $value;
    }

}
