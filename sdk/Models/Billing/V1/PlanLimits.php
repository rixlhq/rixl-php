<?php

namespace Rixl\Sdk\Models\Billing\V1;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PlanLimits implements Parsable 
{
    /**
     * @var int|null $api_requests_per_month The api_requests_per_month property
    */
    private ?int $api_requests_per_month = null;
    
    /**
     * @var string|null $bandwidth_bytes The bandwidth_bytes property
    */
    private ?string $bandwidth_bytes = null;
    
    /**
     * @var int|null $max_images The max_images property
    */
    private ?int $max_images = null;
    
    /**
     * @var int|null $max_projects The max_projects property
    */
    private ?int $max_projects = null;
    
    /**
     * @var int|null $max_team_members The max_team_members property
    */
    private ?int $max_team_members = null;
    
    /**
     * @var int|null $max_videos The max_videos property
    */
    private ?int $max_videos = null;
    
    /**
     * @var string|null $storage_bytes The storage_bytes property
    */
    private ?string $storage_bytes = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PlanLimits
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PlanLimits {
        return new PlanLimits();
    }

    /**
     * Gets the api_requests_per_month property value. The api_requests_per_month property
     * @return int|null
    */
    public function getApiRequestsPerMonth(): ?int {
        return $this->api_requests_per_month;
    }

    /**
     * Gets the bandwidth_bytes property value. The bandwidth_bytes property
     * @return string|null
    */
    public function getBandwidthBytes(): ?string {
        return $this->bandwidth_bytes;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'api_requests_per_month' => fn(ParseNode $n) => $o->setApiRequestsPerMonth($n->getIntegerValue()),
            'bandwidth_bytes' => fn(ParseNode $n) => $o->setBandwidthBytes($n->getStringValue()),
            'max_images' => fn(ParseNode $n) => $o->setMaxImages($n->getIntegerValue()),
            'max_projects' => fn(ParseNode $n) => $o->setMaxProjects($n->getIntegerValue()),
            'max_team_members' => fn(ParseNode $n) => $o->setMaxTeamMembers($n->getIntegerValue()),
            'max_videos' => fn(ParseNode $n) => $o->setMaxVideos($n->getIntegerValue()),
            'storage_bytes' => fn(ParseNode $n) => $o->setStorageBytes($n->getStringValue()),
        ];
    }

    /**
     * Gets the max_images property value. The max_images property
     * @return int|null
    */
    public function getMaxImages(): ?int {
        return $this->max_images;
    }

    /**
     * Gets the max_projects property value. The max_projects property
     * @return int|null
    */
    public function getMaxProjects(): ?int {
        return $this->max_projects;
    }

    /**
     * Gets the max_team_members property value. The max_team_members property
     * @return int|null
    */
    public function getMaxTeamMembers(): ?int {
        return $this->max_team_members;
    }

    /**
     * Gets the max_videos property value. The max_videos property
     * @return int|null
    */
    public function getMaxVideos(): ?int {
        return $this->max_videos;
    }

    /**
     * Gets the storage_bytes property value. The storage_bytes property
     * @return string|null
    */
    public function getStorageBytes(): ?string {
        return $this->storage_bytes;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('api_requests_per_month', $this->getApiRequestsPerMonth());
        $writer->writeStringValue('bandwidth_bytes', $this->getBandwidthBytes());
        $writer->writeIntegerValue('max_images', $this->getMaxImages());
        $writer->writeIntegerValue('max_projects', $this->getMaxProjects());
        $writer->writeIntegerValue('max_team_members', $this->getMaxTeamMembers());
        $writer->writeIntegerValue('max_videos', $this->getMaxVideos());
        $writer->writeStringValue('storage_bytes', $this->getStorageBytes());
    }

    /**
     * Sets the api_requests_per_month property value. The api_requests_per_month property
     * @param int|null $value Value to set for the api_requests_per_month property.
    */
    public function setApiRequestsPerMonth(?int $value): void {
        $this->api_requests_per_month = $value;
    }

    /**
     * Sets the bandwidth_bytes property value. The bandwidth_bytes property
     * @param string|null $value Value to set for the bandwidth_bytes property.
    */
    public function setBandwidthBytes(?string $value): void {
        $this->bandwidth_bytes = $value;
    }

    /**
     * Sets the max_images property value. The max_images property
     * @param int|null $value Value to set for the max_images property.
    */
    public function setMaxImages(?int $value): void {
        $this->max_images = $value;
    }

    /**
     * Sets the max_projects property value. The max_projects property
     * @param int|null $value Value to set for the max_projects property.
    */
    public function setMaxProjects(?int $value): void {
        $this->max_projects = $value;
    }

    /**
     * Sets the max_team_members property value. The max_team_members property
     * @param int|null $value Value to set for the max_team_members property.
    */
    public function setMaxTeamMembers(?int $value): void {
        $this->max_team_members = $value;
    }

    /**
     * Sets the max_videos property value. The max_videos property
     * @param int|null $value Value to set for the max_videos property.
    */
    public function setMaxVideos(?int $value): void {
        $this->max_videos = $value;
    }

    /**
     * Sets the storage_bytes property value. The storage_bytes property
     * @param string|null $value Value to set for the storage_bytes property.
    */
    public function setStorageBytes(?string $value): void {
        $this->storage_bytes = $value;
    }

}
