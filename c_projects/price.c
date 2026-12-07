
#include <stdio.h>

int main()
{
    int price1, price2;

    printf("Enter the price at Supermarket 1: ");
    scanf("%d", &price1);

    printf("Enter the price at Supermarket 2: ");
    scanf("%d", &price2);

    if (price1 <= 0 || price2 <= 0)
    {
        printf("Error: Invalid entry.Prices must be greater than zero.");
    }
    {
        if (price1 < price2)
        {
            printf("Supermarket 1 offers the product at a lower price.");
        }
        else 
        {
            printf("Supermarket 2 offers the product at a lower price.");
        }
    
    }

    return 0;
}
