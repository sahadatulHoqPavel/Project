  /**
   * কিভাবে Insert করবো ক্লাস ক্রিয়েট করে আবার Delete করবো
   */
  public class ArrayOperation {
    
    int[] arr = new int[10];
    int size =0;
    
    
    void insert(int pos, int value){
      
      if(pos > size || pos < 0){
        
        System.out.println("Invalid Position");
        
      }
      // System.out.print("Position  "+pos +"  "+ value +"\n");
      
      for(int i =size; i>pos;i--){
        arr[i]=arr[i-1];
        
        // System.out.println("(loop)----Position =" +pos +",  Arra[i] = "+arr[i]+", Size ="+size);
      
        
      }
      arr[pos]=value;
      size++;
     
      // System.out.println("\n size ="+size+"  pos ="+ pos +"  "+arr[0] 
      // +"  "+arr[1]+"  "+arr[2]+"  "+
      // arr[3]+"   "+arr[4]+"\n");
      //  size++;
    // System.out.println("Pos = " + pos + ",   Size = "+size+",  arr[Pos] = "+ arr[pos]+ " arr[2]"+ arr[2] ;
      
    }
    // System.out.println();

    void delete(int pos){
      if (pos>=size || pos <0) {
          
        System.out.println("Invalid Position");

      }
      for(int i = pos; i < size-1; i++){
        arr[i]=arr[i+1];
      }
      size--;


    }


    void travers(){
        System.out.print("Output \n");
      
      for(int i =0; i<size; i++){
        System.out.print(i+"--  " +arr[i]+"\n");
      }
      System.out.println();
         
    }
    
       /** ১. প্রথম মেথড এ পজিশন আর ভ্যালু পাঠাই
     * ২. আবার পাঁঠায়.
     * ৩. আবার পাঁঠায় পজিশন ঠিক থাকবে আর value চেঞ্জ হবে
     * 
     * 
     * */ 
    
    public static void main(String[] args){
      
      ArrayOperation ao = new ArrayOperation();
      ao.insert(0,10); // Print = [0]
      ao.insert(1,15); // Print = [2]
      ao.insert(2,20); // Print = [4]
      ao.insert(1,30); // Print = [1]
      ao.insert(3,40); // Print = [3]
      ao.travers();
      ao.delete(3);
      ao.travers();   
       
    }
    
  }
