export enum PropertyTypeEnum {
    Apartment = 'apartment',
    House = 'house',
    Loft = 'loft',
    Villa = 'villa',
}

export const PropertyTypeColors: Record<PropertyTypeEnum, string> = {
    [PropertyTypeEnum.Apartment]: 'green',
    [PropertyTypeEnum.House]: 'indigo',
    [PropertyTypeEnum.Loft]: 'yellow',
    [PropertyTypeEnum.Villa]: 'purple',
};
