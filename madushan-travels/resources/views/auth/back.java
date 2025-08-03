/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 */

package com.mycompany.basick_java_back;
import java .util.Scanner;
/**
 *
 * @author Pasindu
 */
public class Basick_java_back {

    public static void main(String[] args) {
        Scanner in =new Scanner (System.in);
        
    System.out.println("=======================================");
    System.out.println("                  Abc Back             ");
    System.out.println("=======================================");
    System.out.println("1.Check balance");
    System.out.println("2.Withdraw");
    System.out.println("Deposit");
    System.out.println("Exit");
    System.out.println("=======================================");
    System.out.println("Enter your choice :");
    int choice=in.nextInt();
    
    float balance =1000.0f;
    switch(choice){
        case 1 -> System.out.println("your account balance is : Rs."+balance);
        case 2 -> {
            System.out.print("Enter your Withdraw Ammount:Rs.");
            float withdraw=in.nextFloat();
            if(withdraw>balance){
                System.out.println("you have a insufficiant balance");
            }
            else{
                balance=balance-withdraw;
                System.out.println("withdraw successfull..\n.your account balance is :Rs.%f "+balance);
                
            }
            }
        case 3 -> {
            System.out.print("Enter your deposit ammount :Rs.");
            float deposit=in.nextFloat();
            balance=balance+deposit;
            System.out.println("Deposit successfull..Your account balance is :Rs."+balance);
            }
            
        case 4 -> System.out.println("Thank you.");
        default -> System.out.println("invalied  choice....");
            }
            
        
        
    }
    }


