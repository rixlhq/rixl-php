<?php

namespace Rixl\Sdk\Models\Activity\V1;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Rixl\Sdk\Models\Google\Protobuf\Struct;

class ActivityRecord implements Parsable 
{
    /**
     * @var string|null $action The action property
    */
    private ?string $action = null;
    
    /**
     * @var string|null $actor_id The actor_id property
    */
    private ?string $actor_id = null;
    
    /**
     * @var string|null $actor_label The actor_label property
    */
    private ?string $actor_label = null;
    
    /**
     * @var string|null $actor_type The actor_type property
    */
    private ?string $actor_type = null;
    
    /**
     * @var string|null $client_ip The client_ip property
    */
    private ?string $client_ip = null;
    
    /**
     * @var string|null $error_code The error_code property
    */
    private ?string $error_code = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var Struct|null $metadata A JSON object whose property values may be any JSON value.
    */
    private ?Struct $metadata = null;
    
    /**
     * @var DateTime|null $occurred_at A point in time in RFC 3339 format, with up to nanosecond precision. Output uses UTC (`Z`); input may use an offset from UTC.
    */
    private ?DateTime $occurred_at = null;
    
    /**
     * @var string|null $outcome The outcome property
    */
    private ?string $outcome = null;
    
    /**
     * @var string|null $project_id The project_id property
    */
    private ?string $project_id = null;
    
    /**
     * @var string|null $request_id The request_id property
    */
    private ?string $request_id = null;
    
    /**
     * @var string|null $resource_id The resource_id property
    */
    private ?string $resource_id = null;
    
    /**
     * @var string|null $resource_type The resource_type property
    */
    private ?string $resource_type = null;
    
    /**
     * @var string|null $user_agent The user_agent property
    */
    private ?string $user_agent = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ActivityRecord
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ActivityRecord {
        return new ActivityRecord();
    }

    /**
     * Gets the action property value. The action property
     * @return string|null
    */
    public function getAction(): ?string {
        return $this->action;
    }

    /**
     * Gets the actor_id property value. The actor_id property
     * @return string|null
    */
    public function getActorId(): ?string {
        return $this->actor_id;
    }

    /**
     * Gets the actor_label property value. The actor_label property
     * @return string|null
    */
    public function getActorLabel(): ?string {
        return $this->actor_label;
    }

    /**
     * Gets the actor_type property value. The actor_type property
     * @return string|null
    */
    public function getActorType(): ?string {
        return $this->actor_type;
    }

    /**
     * Gets the client_ip property value. The client_ip property
     * @return string|null
    */
    public function getClientIp(): ?string {
        return $this->client_ip;
    }

    /**
     * Gets the error_code property value. The error_code property
     * @return string|null
    */
    public function getErrorCode(): ?string {
        return $this->error_code;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'action' => fn(ParseNode $n) => $o->setAction($n->getStringValue()),
            'actor_id' => fn(ParseNode $n) => $o->setActorId($n->getStringValue()),
            'actor_label' => fn(ParseNode $n) => $o->setActorLabel($n->getStringValue()),
            'actor_type' => fn(ParseNode $n) => $o->setActorType($n->getStringValue()),
            'client_ip' => fn(ParseNode $n) => $o->setClientIp($n->getStringValue()),
            'error_code' => fn(ParseNode $n) => $o->setErrorCode($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'metadata' => fn(ParseNode $n) => $o->setMetadata($n->getObjectValue([Struct::class, 'createFromDiscriminatorValue'])),
            'occurred_at' => fn(ParseNode $n) => $o->setOccurredAt($n->getDateTimeValue()),
            'outcome' => fn(ParseNode $n) => $o->setOutcome($n->getStringValue()),
            'project_id' => fn(ParseNode $n) => $o->setProjectId($n->getStringValue()),
            'request_id' => fn(ParseNode $n) => $o->setRequestId($n->getStringValue()),
            'resource_id' => fn(ParseNode $n) => $o->setResourceId($n->getStringValue()),
            'resource_type' => fn(ParseNode $n) => $o->setResourceType($n->getStringValue()),
            'user_agent' => fn(ParseNode $n) => $o->setUserAgent($n->getStringValue()),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the metadata property value. A JSON object whose property values may be any JSON value.
     * @return Struct|null
    */
    public function getMetadata(): ?Struct {
        return $this->metadata;
    }

    /**
     * Gets the occurred_at property value. A point in time in RFC 3339 format, with up to nanosecond precision. Output uses UTC (`Z`); input may use an offset from UTC.
     * @return DateTime|null
    */
    public function getOccurredAt(): ?DateTime {
        return $this->occurred_at;
    }

    /**
     * Gets the outcome property value. The outcome property
     * @return string|null
    */
    public function getOutcome(): ?string {
        return $this->outcome;
    }

    /**
     * Gets the project_id property value. The project_id property
     * @return string|null
    */
    public function getProjectId(): ?string {
        return $this->project_id;
    }

    /**
     * Gets the request_id property value. The request_id property
     * @return string|null
    */
    public function getRequestId(): ?string {
        return $this->request_id;
    }

    /**
     * Gets the resource_id property value. The resource_id property
     * @return string|null
    */
    public function getResourceId(): ?string {
        return $this->resource_id;
    }

    /**
     * Gets the resource_type property value. The resource_type property
     * @return string|null
    */
    public function getResourceType(): ?string {
        return $this->resource_type;
    }

    /**
     * Gets the user_agent property value. The user_agent property
     * @return string|null
    */
    public function getUserAgent(): ?string {
        return $this->user_agent;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('action', $this->getAction());
        $writer->writeStringValue('actor_id', $this->getActorId());
        $writer->writeStringValue('actor_label', $this->getActorLabel());
        $writer->writeStringValue('actor_type', $this->getActorType());
        $writer->writeStringValue('client_ip', $this->getClientIp());
        $writer->writeStringValue('error_code', $this->getErrorCode());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('metadata', $this->getMetadata());
        $writer->writeDateTimeValue('occurred_at', $this->getOccurredAt());
        $writer->writeStringValue('outcome', $this->getOutcome());
        $writer->writeStringValue('project_id', $this->getProjectId());
        $writer->writeStringValue('request_id', $this->getRequestId());
        $writer->writeStringValue('resource_id', $this->getResourceId());
        $writer->writeStringValue('resource_type', $this->getResourceType());
        $writer->writeStringValue('user_agent', $this->getUserAgent());
    }

    /**
     * Sets the action property value. The action property
     * @param string|null $value Value to set for the action property.
    */
    public function setAction(?string $value): void {
        $this->action = $value;
    }

    /**
     * Sets the actor_id property value. The actor_id property
     * @param string|null $value Value to set for the actor_id property.
    */
    public function setActorId(?string $value): void {
        $this->actor_id = $value;
    }

    /**
     * Sets the actor_label property value. The actor_label property
     * @param string|null $value Value to set for the actor_label property.
    */
    public function setActorLabel(?string $value): void {
        $this->actor_label = $value;
    }

    /**
     * Sets the actor_type property value. The actor_type property
     * @param string|null $value Value to set for the actor_type property.
    */
    public function setActorType(?string $value): void {
        $this->actor_type = $value;
    }

    /**
     * Sets the client_ip property value. The client_ip property
     * @param string|null $value Value to set for the client_ip property.
    */
    public function setClientIp(?string $value): void {
        $this->client_ip = $value;
    }

    /**
     * Sets the error_code property value. The error_code property
     * @param string|null $value Value to set for the error_code property.
    */
    public function setErrorCode(?string $value): void {
        $this->error_code = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the metadata property value. A JSON object whose property values may be any JSON value.
     * @param Struct|null $value Value to set for the metadata property.
    */
    public function setMetadata(?Struct $value): void {
        $this->metadata = $value;
    }

    /**
     * Sets the occurred_at property value. A point in time in RFC 3339 format, with up to nanosecond precision. Output uses UTC (`Z`); input may use an offset from UTC.
     * @param DateTime|null $value Value to set for the occurred_at property.
    */
    public function setOccurredAt(?DateTime $value): void {
        $this->occurred_at = $value;
    }

    /**
     * Sets the outcome property value. The outcome property
     * @param string|null $value Value to set for the outcome property.
    */
    public function setOutcome(?string $value): void {
        $this->outcome = $value;
    }

    /**
     * Sets the project_id property value. The project_id property
     * @param string|null $value Value to set for the project_id property.
    */
    public function setProjectId(?string $value): void {
        $this->project_id = $value;
    }

    /**
     * Sets the request_id property value. The request_id property
     * @param string|null $value Value to set for the request_id property.
    */
    public function setRequestId(?string $value): void {
        $this->request_id = $value;
    }

    /**
     * Sets the resource_id property value. The resource_id property
     * @param string|null $value Value to set for the resource_id property.
    */
    public function setResourceId(?string $value): void {
        $this->resource_id = $value;
    }

    /**
     * Sets the resource_type property value. The resource_type property
     * @param string|null $value Value to set for the resource_type property.
    */
    public function setResourceType(?string $value): void {
        $this->resource_type = $value;
    }

    /**
     * Sets the user_agent property value. The user_agent property
     * @param string|null $value Value to set for the user_agent property.
    */
    public function setUserAgent(?string $value): void {
        $this->user_agent = $value;
    }

}
